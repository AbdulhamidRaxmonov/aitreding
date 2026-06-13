class SignalModel {
  final int id;
  final String symbol;
  final String marketType;
  final String signalType;
  final double? entryPrice;
  final double? stopLoss;
  final double? takeProfit1;
  final double? takeProfit2;
  final double? takeProfit3;
  final String? timeframe;
  final String? riskLevel;
  final double? riskRewardRatio;
  final String? analysis;
  final String? chartImageUrl;
  final String status;
  final bool isPremium;
  final bool isActive;
  final bool locked;
  final String? badgeColor;
  final double? resultPercentage;
  final DateTime? expiresAt;
  final DateTime? createdAt;

  SignalModel({
    required this.id,
    required this.symbol,
    required this.marketType,
    required this.signalType,
    this.entryPrice,
    this.stopLoss,
    this.takeProfit1,
    this.takeProfit2,
    this.takeProfit3,
    this.timeframe,
    this.riskLevel,
    this.riskRewardRatio,
    this.analysis,
    this.chartImageUrl,
    required this.status,
    required this.isPremium,
    required this.isActive,
    required this.locked,
    this.badgeColor,
    this.resultPercentage,
    this.expiresAt,
    this.createdAt,
  });

  bool get isBuy   => signalType == 'buy';
  bool get isClosed => status != 'active';

  factory SignalModel.fromJson(Map<String, dynamic> json) => SignalModel(
    id:                 json['id'],
    symbol:             json['symbol'] ?? '',
    marketType:         json['market_type'] ?? '',
    signalType:         json['signal_type'] ?? '',
    entryPrice:         (json['entry_price'] as num?)?.toDouble(),
    stopLoss:           (json['stop_loss'] as num?)?.toDouble(),
    takeProfit1:        (json['take_profit_1'] as num?)?.toDouble(),
    takeProfit2:        (json['take_profit_2'] as num?)?.toDouble(),
    takeProfit3:        (json['take_profit_3'] as num?)?.toDouble(),
    timeframe:          json['timeframe'],
    riskLevel:          json['risk_level'],
    riskRewardRatio:    (json['risk_reward_ratio'] as num?)?.toDouble(),
    analysis:           json['analysis'],
    chartImageUrl:      json['chart_image_url'],
    status:             json['status'] ?? 'active',
    isPremium:          json['is_premium'] ?? false,
    isActive:           json['is_active'] ?? true,
    locked:             json['locked'] ?? false,
    badgeColor:         json['badge_color'],
    resultPercentage:   (json['result_percentage'] as num?)?.toDouble(),
    expiresAt:  json['expires_at'] != null ? DateTime.tryParse(json['expires_at']) : null,
    createdAt:  json['created_at'] != null ? DateTime.tryParse(json['created_at']) : null,
  );
}
