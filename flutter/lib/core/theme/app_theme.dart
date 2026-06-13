import 'package:flutter/material.dart';

class AppColors {
  // Brand
  static const primary    = Color(0xFF6C63FF);
  static const secondary  = Color(0xFF00C853);
  static const accent     = Color(0xFFFFD740);

  // Backgrounds
  static const darkBg     = Color(0xFF0F1117);
  static const cardBg     = Color(0xFF1E2130);
  static const surfaceBg  = Color(0xFF252836);

  // Signal colors
  static const strongBuy  = Color(0xFF00C853);
  static const buy        = Color(0xFF69F0AE);
  static const neutral    = Color(0xFFFFD740);
  static const sell       = Color(0xFFFF6D00);
  static const strongSell = Color(0xFFD50000);

  // Text
  static const textPrimary   = Color(0xFFFFFFFF);
  static const textSecondary = Color(0xFF9CA3AF);
  static const textHint      = Color(0xFF6B7280);

  // Market types
  static const crypto     = Color(0xFFF7931A);
  static const forex      = Color(0xFF2196F3);
  static const stocks     = Color(0xFF4CAF50);
  static const commodities= Color(0xFFFF9800);
  static const indices    = Color(0xFF9C27B0);

  static const divider    = Color(0xFF2D3148);
  static const error      = Color(0xFFEF4444);
  static const success    = Color(0xFF22C55E);
  static const warning    = Color(0xFFF59E0B);
}

class AppTheme {
  static ThemeData get dark {
    return ThemeData(
      useMaterial3: true,
      brightness: Brightness.dark,
      scaffoldBackgroundColor: AppColors.darkBg,
      fontFamily: 'Inter',
      colorScheme: const ColorScheme.dark(
        primary:   AppColors.primary,
        secondary: AppColors.secondary,
        surface:   AppColors.cardBg,
        error:     AppColors.error,
      ),
      appBarTheme: const AppBarTheme(
        backgroundColor: AppColors.darkBg,
        elevation: 0,
        centerTitle: true,
        iconTheme: IconThemeData(color: AppColors.textPrimary),
        titleTextStyle: TextStyle(
          color: AppColors.textPrimary,
          fontSize: 17,
          fontWeight: FontWeight.w600,
          fontFamily: 'Inter',
        ),
      ),
      bottomNavigationBarTheme: const BottomNavigationBarThemeData(
        backgroundColor: AppColors.cardBg,
        selectedItemColor: AppColors.primary,
        unselectedItemColor: AppColors.textHint,
        type: BottomNavigationBarType.fixed,
        elevation: 0,
      ),
      cardTheme: CardThemeData(
        color: AppColors.cardBg,
        elevation: 0,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(16),
          side: const BorderSide(color: AppColors.divider, width: .8),
        ),
      ),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: AppColors.surfaceBg,
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: const BorderSide(color: AppColors.divider),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: const BorderSide(color: AppColors.divider),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: const BorderSide(color: AppColors.primary, width: 1.5),
        ),
        labelStyle: const TextStyle(color: AppColors.textSecondary),
        hintStyle: const TextStyle(color: AppColors.textHint),
      ),
      elevatedButtonTheme: ElevatedButtonThemeData(
        style: ElevatedButton.styleFrom(
          backgroundColor: AppColors.primary,
          foregroundColor: Colors.white,
          elevation: 0,
          padding: const EdgeInsets.symmetric(vertical: 14, horizontal: 24),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          textStyle: const TextStyle(
            fontSize: 15, fontWeight: FontWeight.w600, fontFamily: 'Inter',
          ),
        ),
      ),
      textButtonTheme: TextButtonThemeData(
        style: TextButton.styleFrom(foregroundColor: AppColors.primary),
      ),
      dividerTheme: const DividerThemeData(color: AppColors.divider, space: 1),
    );
  }
}

// Signal helpers
class SignalHelper {
  static Color color(String? signal) => switch(signal) {
    'strong_buy'  => AppColors.strongBuy,
    'buy'         => AppColors.buy,
    'neutral'     => AppColors.neutral,
    'sell'        => AppColors.sell,
    'strong_sell' => AppColors.strongSell,
    _             => AppColors.textHint,
  };

  static String label(String? signal) => switch(signal) {
    'strong_buy'  => 'Strong Buy',
    'buy'         => 'Buy',
    'neutral'     => 'Neutral',
    'sell'        => 'Sell',
    'strong_sell' => 'Strong Sell',
    _             => 'Analyzing…',
  };

  static IconData icon(String? signal) => switch(signal) {
    'strong_buy'  => Icons.trending_up,
    'buy'         => Icons.arrow_upward,
    'neutral'     => Icons.remove,
    'sell'        => Icons.arrow_downward,
    'strong_sell' => Icons.trending_down,
    _             => Icons.hourglass_empty,
  };
}

Color marketColor(String type) => switch(type) {
  'crypto'      => AppColors.crypto,
  'forex'       => AppColors.forex,
  'stocks'      => AppColors.stocks,
  'commodities' => AppColors.commodities,
  'indices'     => AppColors.indices,
  _             => AppColors.primary,
};
