class AppConstants {
  static const appName    = 'TradeBuddy AI';
  static const appVersion = '1.0.0';

  // API
  static const baseUrl    = 'https://your-api-domain.com/api';
  static const apiTimeout = 30; // seconds

  // Storage Keys
  static const tokenKey       = 'auth_token';
  static const userKey        = 'user_data';
  static const onboardingKey  = 'onboarding_done';
  static const themeKey       = 'theme_mode';
  static const languageKey    = 'language';

  // Market Types
  static const marketTypes = ['crypto', 'forex', 'stocks', 'commodities', 'indices'];

  // Timeframes
  static const timeframes = ['1m', '5m', '15m', '30m', '1h', '4h', '1d', '1w', '1M'];

  // Trade Types
  static const tradeTypes = ['spot', 'futures'];

  // Image max size (bytes)
  static const maxImageSize = 10 * 1024 * 1024; // 10MB

  // Pagination
  static const defaultPageSize = 15;

  // Animation durations
  static const shortDuration  = Duration(milliseconds: 200);
  static const mediumDuration = Duration(milliseconds: 400);
  static const longDuration   = Duration(milliseconds: 600);
}
