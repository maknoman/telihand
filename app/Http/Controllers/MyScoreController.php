<?php

namespace App\Http\Controllers;

use App\Models\MyScore;
use App\Models\ShareableLink;
use Common\Core\BaseController;
use Illuminate\Http\Request;
use App\Models\UserPayoutInfo;
use App\Models\PayoutRequest;

class MyScoreController extends BaseController
{
    public function index()
    {
        // If user is logged in and has joined, redirect to dashboard
        if (auth()->check() && auth()->user()->myScore) {
            return redirect()->route('referral.dashboard');
        }
        return view('landing.pages.referral');
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->myScore) {
            return $this->success(['myScore' => $user->myScore]);
        }

        $now = now();

        $myScore = MyScore::create([
            'user_id' => $user->id,
            'score' => 0,
            'total_referrals' => 0,
            'total_view' => 0, // Added missing field
            'earnings_summary' => [
                'total' => 0,
                'weekly' => 0,
                'monthly' => 0,
                'available' => 0,
                'pending' => 0,
            ],
            'payout_details' => [
                'method' => 'Pending',
                'next_payout_date' => $now->copy()->addWeek()->toDateString(),
                'next_payout_amount' => 0,
                'status' => 'scheduled',
            ],
            'active_plans' => ['video_plays'],
            'status' => 'active',
            'joined_at' => $now,
        ]);

        $user->setRelation('myScore', $myScore);

        return $this->success(['myScore' => $myScore]);
    }

    public function joinPlan(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|string|in:new_users,video_plays'
        ]);

        $user = $request->user();
        $planId = $request->input('plan_id');

        // Create MyScore if it doesn't exist
        if (!$user->myScore) {
            $this->store($request);
        }

        // Add plan to user's active plans if not already there
        $user->myScore->update([
            'active_plans' => array_unique(array_merge($user->myScore->active_plans ?? [], [$planId]))
        ]);

        return $this->success([
            'message' => 'Successfully joined the ' . $this->getPlanName($planId) . ' plan!',
            'redirect_url' => route('referral.dashboard')
        ]);
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();
        
        if (!$user->myScore) {
            return redirect()->route('referral')->with('error', 'Please join the referral program first.');
        }

        $myScore = $user->myScore;

        return view('referral.dashboard', [
            'myScore' => $myScore,
            'activeTab' => 'dashboard'
        ]);
    }

    public function share(Request $request)
    {
        $user = $request->user();
        
        if (!$user->myScore) {
            return redirect()->route('referral')->with('error', 'Please join the referral program first.');
        }

        $referralLinks = $this->getShareableLinks($user);

        return view('referral.share', [
            'myScore' => $user->myScore,
            'referralLinks' => $referralLinks,
            'activeTab' => 'share'
        ]);
    }

    public function plan(Request $request)
    {
        $user = $request->user();
        
        if (!$user->myScore) {
            return redirect()->route('referral')->with('error', 'Please join the referral program first.');
        }

        return view('referral.plan', [
            'myScore' => $user->myScore,
            'activeTab' => 'plan'
        ]);
    }

    public function rewards(Request $request)
    {
        $user = $request->user();
        
        if (!$user->myScore) {
            return redirect()->route('referral')->with('error', 'Please join the referral program first.');
        }

        $rewardHistory = $this->getRewardHistory($user->id);

        return view('referral.rewards', [
            'myScore' => $user->myScore,
            'rewardHistory' => $rewardHistory,
            'activeTab' => 'rewards'
        ]);
    }

    public function analytics(Request $request)
    {
        $user = $request->user();
        
        if (!$user->myScore) {
            return redirect()->route('referral')->with('error', 'Please join the referral program first.');
        }

        $analytics = $this->getAnalyticsData($user->id);

        return view('referral.analytics', [
            'myScore' => $user->myScore,
            'analytics' => $analytics,
            'activeTab' => 'analytics'
        ]);
    }

    public function guide(Request $request) // Changed from earnings() to guide()
    {
        $user = $request->user();
        
        if (!$user->myScore) {
            return redirect()->route('referral')->with('error', 'Please join the referral program first.');
        }

        $earningStrategies = $this->getEarningStrategies();
        $successStories = $this->getSuccessStories();
        $platformTips = $this->getPlatformTips();

        return view('referral.guide', [
            'myScore' => $user->myScore,
            'earningStrategies' => $earningStrategies,
            'successStories' => $successStories,
            'platformTips' => $platformTips,
            'activeTab' => 'guide'
        ]);
    }

    public function payout(Request $request)
    {
        $user = $request->user();
        
        if (!$user->myScore) {
            return redirect()->route('referral')->with('error', 'Please join the referral program first.');
        }

        $payoutInfo = UserPayoutInfo::where('user_id', $user->id)->first();
        $payoutHistory = PayoutRequest::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $availableBalance = $user->myScore->earnings_summary['available'] ?? 0;
        $canRequestPayout = $availableBalance >= 10;

        return view('referral.payout', [
            'myScore' => $user->myScore,
            'payoutInfo' => $payoutInfo,
            'payoutHistory' => $payoutHistory,
            'canRequestPayout' => $canRequestPayout,
            'availableBalance' => $availableBalance,
            'activeTab' => 'payout'
        ]);
    }

    public function storePayoutInfo(Request $request)
    {
        $user = $request->user();
        
        if (!$user->myScore) {
            return $this->error('Please join the referral program first.');
        }

        $validated = $request->validate([
            'payment_method' => 'required|string|in:paypal,bank_transfer,skrill,payoneer',
            'account_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'account_email' => 'nullable|email|max:255',
            'bank_name' => 'nullable|string|max:255',
            'swift_code' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
        ]);

        try {
            UserPayoutInfo::updateOrCreate(
                ['user_id' => $user->id],
                $validated
            );

            return redirect()->route('referral.payout')
                ->with('success', 'Payout information saved successfully!');
        } catch (\Exception $e) {
            return redirect()->route('referral.payout')
                ->with('error', 'Failed to save payout information. Please try again.');
        }
    }

    public function requestPayout(Request $request)
    {
        $user = $request->user();
        
        if (!$user->myScore) {
            return $this->error('Please join the referral program first.');
        }

        $availableBalance = $user->myScore->earnings_summary['available'] ?? 0;

        $validated = $request->validate([
            'amount' => 'required|numeric|min:10|max:' . $availableBalance,
            'notes' => 'nullable|string|max:500'
        ]);

        // Check if user has payout info
        $payoutInfo = UserPayoutInfo::where('user_id', $user->id)->first();
        if (!$payoutInfo) {
            return redirect()->route('referral.payout')
                ->with('error', 'Please set up your payout information first.');
        }

        // Check minimum amount
        if ($availableBalance < 10) {
            return redirect()->route('referral.payout')
                ->with('error', 'Minimum $10 required to request payout.');
        }

        try {
            \DB::transaction(function () use ($validated, $user, $payoutInfo, $availableBalance) {
                // Create payout request
                PayoutRequest::create([
                    'user_id' => $user->id,
                    'amount' => $validated['amount'],
                    'payment_method' => $payoutInfo->payment_method,
                    'status' => PayoutRequest::STATUS_PENDING,
                    'notes' => $validated['notes'] ?? null
                ]);

                // Update available balance (you might want to create a separate pending balance)
                $earningsSummary = $user->myScore->earnings_summary;
                $earningsSummary['available'] = $availableBalance - $validated['amount'];
                $earningsSummary['pending'] = ($earningsSummary['pending'] ?? 0) + $validated['amount'];
                
                $user->myScore->update([
                    'earnings_summary' => $earningsSummary
                ]);
            });

            return redirect()->route('referral.payout')
                ->with('success', 'Payout request submitted successfully! It will be processed within 3-5 business days.');
        } catch (\Exception $e) {
            return redirect()->route('referral.payout')
                ->with('error', 'Failed to submit payout request. Please try again.');
        }
    }

    public function payoutHistory(Request $request)
    {
        $user = $request->user();
        
        if (!$user->myScore) {
            return redirect()->route('referral')->with('error', 'Please join the referral program first.');
        }

        $payoutHistory = PayoutRequest::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('referral.payout-history', [
            'myScore' => $user->myScore,
            'payoutHistory' => $payoutHistory,
            'activeTab' => 'payout'
        ]);
    }

    private function getShareableLinks($user)
    {
        $appUrl = config('app.url');

        $links = ShareableLink::where('user_id', $user->id)
            ->where(function($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
            })
            ->get()
            ->map(function ($link) use ($appUrl) {
                return [
                    'id' => $link->id,
                    'name' => $link->name,
                    'url' => $appUrl . '/drive/s/' . $link->hash,
                    'type' => $link->type,
                    'hash' => $link->hash,
                    'clicks' => $link->clicks ?? 0,
                    'conversions' => $link->conversions ?? 0,
                    'allow_download' => $link->allow_download,
                    'allow_edit' => $link->allow_edit,
                    'expires_at' => $link->expires_at,
                    'created_at' => $link->created_at,
                ];
            })
            ->toArray();

        return $links;
    }

    private function getRewardHistory($userId)
    {
        return [
            [
                'date' => now()->subDays(2)->format('Y-m-d'),
                'type' => 'Video Plays',
                'description' => '1,250 views',
                'amount' => 2.50,
                'status' => 'credited'
            ],
            [
                'date' => now()->subDays(5)->format('Y-m-d'),
                'type' => 'Video Plays',
                'description' => '3,420 views',
                'amount' => 6.84,
                'status' => 'credited'
            ],
            [
                'date' => now()->subDays(8)->format('Y-m-d'),
                'type' => 'Video Plays',
                'description' => '2,150 views',
                'amount' => 4.30,
                'status' => 'pending'
            ],
            [
                'date' => now()->subDays(12)->format('Y-m-d'),
                'type' => 'Video Plays',
                'description' => '1,800 views',
                'amount' => 3.60,
                'status' => 'credited'
            ]
        ];
    }

    private function getAnalyticsData($userId)
    {
        return [
            'total_views' => rand(10000, 50000),
            'total_earnings' => rand(500, 2500),
            'conversion_rate' => rand(8, 15) / 100,
            'top_performing_link' => 'Video Content Link',
            'weekly_trend' => 'up'
        ];
    }

    private function getEarningStrategies()
    {
        return [
            'beginner' => [
                [
                    'title' => 'Start with Quality Content',
                    'description' => 'Choose videos that are engaging and valuable to your audience.',
                    'tips' => [
                        'Select educational or entertaining content',
                        'Ensure good video quality',
                        'Choose appropriate video length (3-10 minutes)'
                    ],
                    'potential_earnings' => '$50-200/month'
                ],
                [
                    'title' => 'Share on Multiple Platforms',
                    'description' => 'Diversify your sharing across different social media platforms.',
                    'tips' => [
                        'Start with 3-5 platforms',
                        'Tailor your message for each platform',
                        'Share at optimal times'
                    ],
                    'potential_earnings' => '$100-300/month'
                ]
            ],
            'intermediate' => [
                [
                    'title' => 'Build a Content Strategy',
                    'description' => 'Create a consistent sharing schedule and content plan.',
                    'tips' => [
                        'Plan content themes for each week',
                        'Maintain consistent posting times',
                        'Use content scheduling tools'
                    ],
                    'potential_earnings' => '$300-800/month'
                ],
                [
                    'title' => 'Optimize Based on Analytics',
                    'description' => 'Use performance data to improve your sharing strategy.',
                    'tips' => [
                        'Track which links perform best',
                        'Analyze peak viewing times',
                        'Test different content types'
                    ],
                    'potential_earnings' => '$400-1000/month'
                ]
            ],
            'advanced' => [
                [
                    'title' => 'Build a Referral Network',
                    'description' => 'Focus on bringing in active users who will also share content.',
                    'tips' => [
                        'Create referral incentives',
                        'Provide training for your referrals',
                        'Build a community around your content'
                    ],
                    'potential_earnings' => '$1000-2500/month'
                ],
                [
                    'title' => 'Scale with Automation',
                    'description' => 'Use tools and systems to scale your sharing efforts.',
                    'tips' => [
                        'Implement automated sharing',
                        'Create content batches',
                        'Use analytics for optimization'
                    ],
                    'potential_earnings' => '$2000-5000+/month'
                ]
            ]
        ];
    }

    private function getSuccessStories()
    {
        return [
            [
                'name' => 'Sarah M.',
                'earnings' => '$1,200/month',
                'strategy' => 'Educational Content',
                'story' => 'Started by sharing programming tutorials and now earns consistently through video views and referrals.',
                'timeline' => '6 months',
                'platforms' => ['YouTube', 'Reddit', 'Discord']
            ],
            [
                'name' => 'Mike R.',
                'earnings' => '$2,500/month',
                'strategy' => 'Referral Network',
                'story' => 'Focused on building a strong referral network and now earns primarily through commission from his team.',
                'timeline' => '1 year',
                'platforms' => ['Facebook', 'Telegram', 'WhatsApp']
            ],
            [
                'name' => 'Jessica T.',
                'earnings' => '$800/month',
                'strategy' => 'Niche Content',
                'story' => 'Found success by sharing cooking tutorial videos in specific food enthusiast communities.',
                'timeline' => '4 months',
                'platforms' => ['Instagram', 'Pinterest', 'Food Forums']
            ],
            [
                'name' => 'David K.',
                'earnings' => '$3,200/month',
                'strategy' => 'Multi-Platform Automation',
                'story' => 'Built a system that automatically shares content across 10+ platforms with optimized scheduling.',
                'timeline' => '8 months',
                'platforms' => ['All Major Platforms']
            ]
        ];
    }

    private function getPlatformTips()
    {
        return [
            'facebook' => [
                'name' => 'Facebook',
                'best_for' => 'Community engagement',
                'tips' => [
                    'Join relevant groups and share valuable content',
                    'Post during evening hours (6-9 PM)',
                    'Use engaging thumbnails and descriptions',
                    'Engage with comments to boost visibility'
                ],
                'optimal_content' => 'Educational and entertaining videos',
                'potential_views' => '500-5000 per post'
            ],
            'twitter' => [
                'name' => 'Twitter',
                'best_for' => 'Quick engagement',
                'tips' => [
                    'Use relevant hashtags',
                    'Post multiple times per day',
                    'Engage with trending topics',
                    'Use eye-catching preview cards'
                ],
                'optimal_content' => 'Short, impactful videos',
                'potential_views' => '200-2000 per tweet'
            ],
            'whatsapp' => [
                'name' => 'WhatsApp',
                'best_for' => 'Personal connections',
                'tips' => [
                    'Share in relevant groups',
                    'Send to contacts who would find it valuable',
                    'Include personal recommendations',
                    'Use broadcast lists efficiently'
                ],
                'optimal_content' => 'Personal and valuable content',
                'potential_views' => '50-500 per share'
            ],
            'telegram' => [
                'name' => 'Telegram',
                'best_for' => 'Niche communities',
                'tips' => [
                    'Join large, active channels',
                    'Share in relevant topic groups',
                    'Use channel features effectively',
                    'Engage with community members'
                ],
                'optimal_content' => 'Specialized and niche content',
                'potential_views' => '300-3000 per share'
            ],
            'reddit' => [
                'name' => 'Reddit',
                'best_for' => 'Targeted audiences',
                'tips' => [
                    'Find relevant subreddits',
                    'Follow community rules strictly',
                    'Post at peak activity times',
                    'Provide value beyond just the link'
                ],
                'optimal_content' => 'Specific, high-value content',
                'potential_views' => '1000-10000 per post'
            ]
        ];
    }

    private function getPlanName($planId)
    {
        $plans = [
            'new_users' => 'New Users',
            'video_plays' => 'Video Plays'
        ];

        return $plans[$planId] ?? 'Unknown Plan';
    }
}