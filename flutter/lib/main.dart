import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import 'core/constants/app_constants.dart';
import 'core/theme/app_theme.dart';
import 'providers/auth_provider.dart';
import 'providers/analysis_provider.dart';
import 'providers/signal_provider.dart';
import 'providers/subscription_provider.dart';
import 'screens/auth/splash_screen.dart';
import 'screens/auth/onboarding_screen.dart';
import 'screens/auth/login_screen.dart';
import 'screens/auth/register_screen.dart';
import 'screens/home/main_nav_screen.dart';
import 'screens/subscription/subscription_screen.dart';
import 'screens/analysis/analysis_detail_screen.dart';
import 'screens/signals/signal_detail_screen.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();

  SystemChrome.setSystemUIOverlayStyle(const SystemUiOverlayStyle(
    statusBarColor: Colors.transparent,
    statusBarIconBrightness: Brightness.light,
  ));

  SystemChrome.setPreferredOrientations([
    DeviceOrientation.portraitUp,
    DeviceOrientation.portraitDown,
  ]);

  runApp(const TradeBuddyApp());
}

class TradeBuddyApp extends StatelessWidget {
  const TradeBuddyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        ChangeNotifierProvider(create: (_) => AuthProvider()..init()),
        ChangeNotifierProvider(create: (_) => AnalysisProvider()),
        ChangeNotifierProvider(create: (_) => SignalProvider()),
        ChangeNotifierProvider(create: (_) => SubscriptionProvider()),
      ],
      child: MaterialApp(
        title: AppConstants.appName,
        debugShowCheckedModeBanner: false,
        theme: AppTheme.dark,
        initialRoute: '/splash',
        routes: {
          '/splash':       (_) => const SplashScreen(),
          '/onboarding':   (_) => const OnboardingScreen(),
          '/login':        (_) => const LoginScreen(),
          '/register':     (_) => const RegisterScreen(),
          '/home':         (_) => const MainNavScreen(),
          '/subscription': (_) => const SubscriptionScreen(),
        },
        onGenerateRoute: (settings) {
          if (settings.name == '/analysis-detail') {
            return MaterialPageRoute(
              builder: (_) => AnalysisDetailScreen(analysisId: settings.arguments as int),
            );
          }
          if (settings.name == '/signal-detail') {
            return MaterialPageRoute(
              builder: (_) => SignalDetailScreen(signalId: settings.arguments as int),
            );
          }
          return null;
        },
      ),
    );
  }
}
