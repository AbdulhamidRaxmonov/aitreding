class AnalysisModel {
  final int id;
  final String imageUrl;
  final String marketType;
  final String? symbol;
  final String? timeframe;
  final String? tradeType;
  final String? signal;
  final String? signalLabel;
  final String? signalColor;
  final double? confidenceScore;
  final String? summary;
  final String? trendAnalysis;
  final String? supportResistance;
  final String? patternsDetected;
  final String? indicatorsAnalysis;
  final String? entryPoints;
  final String? exitPoints;
  final String? stopLoss;
  final String? takeProfit;
  final String? riskRewardRatio;
  final String? recommendation;
  final bool isPremiumAnalysis;
  final String status;
  final DateTime? createdAt;

  AnalysisModel({
    required this.id,
    required this.imageUrl,
    required this.marketType,
    this.symbol,
    this.timeframe,
    this.tradeType,
    this.signal,
    this.signalLabel,
    this.signalColor,
    this.confidenceScore,
    this.summary,
    this.trendAnalysis,
    this.supportResistance,
    this.patternsDetected,
    this.indicatorsAnalysis,
    this.entryPoints,
    this.exitPoints,
    this.stopLoss,
    this.takeProfit,
    this.riskRewardRatio,
    this.recommendation,
    required this.isPremiumAnalysis,
    required this.status,
    this.createdAt,
  });

  factory AnalysisModel.fromJson(Map<String, dynamic> json) => AnalysisModel(
    id:                 json['id'],
    imageUrl:           json['image_url'] ?? '',
    marketType:         json['market_type'] ?? '',
    symbol:             json['symbol'],
    timeframe:          json['timeframe'],
    tradeType:          json['trade_type'],
    signal:             json['signal'],
    signalLabel:        json['signal_label'],
    signalColor:        json['signal_color'],
    confidenceScore:    (json['confidence_score'] as num?)?.toDouble(),
    summary:            json['summary'],
    trendAnalysis:      json['trend_analysis'],
    supportResistance:  json['support_resistance'],
    patternsDetected:   json['patterns_detected'],
    indicatorsAnalysis: json['indicators_analysis'],
    entryPoints:        json['entry_points'],
    exitPoints:         json['exit_points'],
    stopLoss:           json['stop_loss'],
    takeProfit:         json['take_profit'],
    riskRewardRatio:    json['risk_reward_ratio'],
    recommendation:     json['recommendation'],
    isPremiumAnalysis:  json['is_premium_analysis'] ?? false,
    status:             json['status'] ?? 'pending',
    createdAt: json['created_at'] != null ? DateTime.tryParse(json['created_at']) : null,
  );
}
