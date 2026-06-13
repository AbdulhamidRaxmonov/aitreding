import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:smooth_page_indicator/smooth_page_indicator.dart';
import '../../core/constants/app_constants.dart';
import '../../core/theme/app_theme.dart';
import '../../widgets/common_widgets.dart';

class OnboardingScreen extends StatefulWidget {
  const OnboardingScreen({super.key});

  @override
  State<OnboardingScreen> createState() => _OnboardingScreenState();
}

class _OnboardingScreenState extends State<OnboardingScreen> {
  final _pageCtrl = PageController();
  int _currentPage = 0;

  final _pages = [
    _OnboardPage(
      icon: Icons.photo_camera,
      gradient: [const Color(0xFF6C63FF), const Color(0xFF9C8FFF)],
      title: 'Snap Any Chart',
      subtitle: 'Take a screenshot or upload any trading chart — crypto, forex, stocks, or commodities.',
    ),
    _OnboardPage(
      icon: Icons.psychology,
      gradient: [const Color(0xFF00C853), const Color(0xFF69F0AE)],
      title: 'AI Instant Analysis',
      subtitle: 'Get professional-grade technical analysis powered by GPT-4o Vision in seconds.',
    ),
    _OnboardPage(
      icon: Icons.trending_up,
      gradient: [const Color(0xFFFF6D00), const Color(0xFFFFD740)],
      title: 'Premium Signals',
      subtitle: 'Access curated buy/sell signals with entry, stop-loss and take-profit targets.',
    ),
    _OnboardPage(
      icon: Icons.book,
      gradient: [const Color(0xFF2196F3), const Color(0xFF00BCD4)],
      title: 'Trading Journal',
      subtitle: 'Log every trade, track your performance, and grow with AI-powered insights.',
    ),
  ];

  @override
  void dispose() {
    _pageCtrl.dispose();
    super.dispose();
  }

  Future<void> _finish() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setBool(AppConstants.onboardingKey, true);
    if (mounted) Navigator.pushReplacementNamed(context, '/login');
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.darkBg,
      body: SafeArea(
        child: Column(children: [
          // Skip
          Align(
            alignment: Alignment.topRight,
            child: TextButton(
              onPressed: _finish,
              child: const Text('Skip', style: TextStyle(color: AppColors.textSecondary)),
            ),
          ),

          // Pages
          Expanded(
            child: PageView.builder(
              controller: _pageCtrl,
              itemCount: _pages.length,
              onPageChanged: (i) => setState(() => _currentPage = i),
              itemBuilder: (_, i) => _buildPage(_pages[i]),
            ),
          ),

          // Dots + Button
          Padding(
            padding: const EdgeInsets.all(32),
            child: Column(children: [
              SmoothPageIndicator(
                controller: _pageCtrl,
                count: _pages.length,
                effect: WormEffect(
                  dotColor: AppColors.surfaceBg,
                  activeDotColor: AppColors.primary,
                  dotHeight: 8,
                  dotWidth: 8,
                ),
              ),
              const SizedBox(height: 32),
              AppButton(
                label: _currentPage == _pages.length - 1 ? 'Get Started' : 'Next',
                width: double.infinity,
                onPressed: () {
                  if (_currentPage == _pages.length - 1) {
                    _finish();
                  } else {
                    _pageCtrl.nextPage(
                      duration: const Duration(milliseconds: 300),
                      curve: Curves.easeInOut,
                    );
                  }
                },
                icon: _currentPage == _pages.length - 1
                    ? Icons.rocket_launch
                    : Icons.arrow_forward,
              ),
            ]),
          ),
        ]),
      ),
    );
  }

  Widget _buildPage(_OnboardPage page) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 32),
      child: Column(mainAxisAlignment: MainAxisAlignment.center, children: [
        Container(
          width: 140, height: 140,
          decoration: BoxDecoration(
            gradient: LinearGradient(colors: page.gradient,
              begin: Alignment.topLeft, end: Alignment.bottomRight),
            borderRadius: BorderRadius.circular(36),
            boxShadow: [
              BoxShadow(color: page.gradient.first.withOpacity(.3),
                blurRadius: 40, spreadRadius: 5),
            ],
          ),
          child: Icon(page.icon, size: 70, color: Colors.white),
        ),
        const SizedBox(height: 48),
        Text(page.title,
          style: const TextStyle(color: Colors.white, fontSize: 28,
            fontWeight: FontWeight.w700, letterSpacing: -.5),
          textAlign: TextAlign.center),
        const SizedBox(height: 16),
        Text(page.subtitle,
          style: const TextStyle(color: AppColors.textSecondary, fontSize: 16, height: 1.6),
          textAlign: TextAlign.center),
      ]),
    );
  }
}

class _OnboardPage {
  final IconData icon;
  final List<Color> gradient;
  final String title;
  final String subtitle;
  const _OnboardPage({required this.icon, required this.gradient,
    required this.title, required this.subtitle});
}
