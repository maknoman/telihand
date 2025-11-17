import {useContext, useEffect, useMemo, useState, useCallback} from 'react';
import {SiteConfigContext} from '@common/core/settings/site-config-context';
import {useIsMobileMediaQuery} from '@ui/utils/hooks/is-mobile-media-query';
import {Button} from '@ui/buttons/button';
import {OpenInNew} from '@ui/icons/material/OpenInNew';
import {SendToMobile} from '@ui/icons/material/SendToMobile';

type CTAView = 'mobile' | 'desktop';

interface InstalledRelatedApp {
  id?: string;
  platform?: string;
  url?: string;
}

declare global {
  interface Navigator {
    getInstalledRelatedApps?: () => Promise<InstalledRelatedApp[]>;
  }
}

const DEFAULT_SCHEME = 'telihand://';

export function VideoPlayerAppCTA({view}: {view: CTAView}) {
  const siteConfig = useContext(SiteConfigContext);
  const mobileApp = siteConfig?.mobileApp;
  const isMobileQuery = useIsMobileMediaQuery();
  const isMobile = Boolean(isMobileQuery);

  const userAgent = typeof navigator !== 'undefined' ? navigator.userAgent : '';
  const isIos = /iPhone|iPad|iPod/i.test(userAgent);

  const fallbackStoreUrl = mobileApp?.ios?.storeUrl || mobileApp?.android?.storeUrl;
  const storeUrl =
    (isIos ? mobileApp?.ios?.storeUrl : mobileApp?.android?.storeUrl) ??
    fallbackStoreUrl;

  if (!mobileApp || !storeUrl) {
    return null;
  }

  if (view === 'mobile' && !isMobile) {
    return null;
  }
  if (view === 'desktop' && isMobile) {
    return null;
  }

  const [appInstalled, setAppInstalled] = useState(false);

  useEffect(() => {
    if (view !== 'mobile' || !isMobile) {
      return;
    }

    if (
      typeof navigator === 'undefined' ||
      !navigator.getInstalledRelatedApps ||
      (!mobileApp?.ios?.bundleId && !mobileApp?.android?.packageName)
    ) {
      return;
    }

    let mounted = true;

    navigator
      .getInstalledRelatedApps()
      .then(apps => {
        if (!mounted || !apps?.length) {
          return;
        }

        const installed = apps.some(app => {
          const knownIds = [
            mobileApp.ios?.bundleId,
            mobileApp.android?.packageName,
          ].filter(Boolean) as string[];
          if (app.id && knownIds.includes(app.id)) {
            return true;
          }
          if (app.url?.toLowerCase().includes('telihand')) {
            return true;
          }
          return false;
        });

        if (mounted) {
          setAppInstalled(installed);
        }
      })
      .catch(() => {
        // ignore
      });

    return () => {
      mounted = false;
    };
  }, [isMobile, mobileApp, view]);

  const scheme = mobileApp.scheme?.trim() || DEFAULT_SCHEME;
  const deepLink = useMemo(() => {
    if (typeof window === 'undefined') {
      return scheme;
    }

    const joiner = scheme.includes('?') ? '&' : '?';
    return `${scheme}${joiner}url=${encodeURIComponent(window.location.href)}`;
  }, [scheme]);

  const openInApp = useCallback(() => {
    if (typeof window === 'undefined') {
      return;
    }
    window.location.href = deepLink;
  }, [deepLink]);

  const openStore = useCallback(() => {
    if (typeof window === 'undefined') {
      return;
    }
    window.open(storeUrl, '_blank');
  }, [storeUrl]);

  const handleClick =
    view === 'desktop'
      ? openStore
      : appInstalled
        ? openInApp
        : openStore;

  const label =
    view === 'desktop'
      ? 'Download on mobile app'
      : appInstalled
        ? 'Open in app'
        : 'Download app';
  const Icon = appInstalled ? OpenInNew : SendToMobile;

  return (
    <Button
      variant="outline"
      size={view === 'desktop' ? 'xs' : '2xs'}
      startIcon={<Icon className="text-white" />}
      onClick={handleClick}
      className="border-white/60 text-white/90"
    >
      {label}
    </Button>
  );
}
