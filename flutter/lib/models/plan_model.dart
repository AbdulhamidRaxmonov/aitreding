class PlanModel {
  final int id;
  final String name;
  final String slug;
  final String? description;
  final double price;
  final String currency;
  final String interval;
  final int intervalCount;
  final int dailyAnalysesLimit;
  final bool isUnlimited;
  final bool isFree;
  final bool isPopular;
  final List<String> features;
  final bool hasAdvancedAnalysis;
  final bool hasSignals;
  final bool hasTradingJournal;
  final bool hasPrioritySupport;
  final bool hasAdFree;

  PlanModel({
    required this.id,
    required this.name,
    required this.slug,
    this.description,
    required this.price,
    required this.currency,
    required this.interval,
    required this.intervalCount,
    required this.dailyAnalysesLimit,
    required this.isUnlimited,
    required this.isFree,
    required this.isPopular,
    required this.features,
    required this.hasAdvancedAnalysis,
    required this.hasSignals,
    required this.hasTradingJournal,
    required this.hasPrioritySupport,
    required this.hasAdFree,
  });

  String get priceLabel {
    if (isFree) return 'Free';
    return '\$${price.toStringAsFixed(2)}/${_intervalLabel}';
  }

  String get _intervalLabel => switch(interval) {
    'week'  => 'week',
    'month' => 'month',
    'year'  => 'year',
    _       => interval,
  };

  factory PlanModel.fromJson(Map<String, dynamic> json) => PlanModel(
    id:                   json['id'],
    name:                 json['name'] ?? '',
    slug:                 json['slug'] ?? '',
    description:          json['description'],
    price:                (json['price'] as num?)?.toDouble() ?? 0,
    currency:             json['currency'] ?? 'USD',
    interval:             json['interval'] ?? 'month',
    intervalCount:        json['interval_count'] ?? 1,
    dailyAnalysesLimit:   json['daily_analyses_limit'] ?? 3,
    isUnlimited:          json['is_unlimited'] ?? false,
    isFree:               json['is_free'] ?? false,
    isPopular:            json['is_popular'] ?? false,
    features:             (json['features'] as List<dynamic>?)?.cast<String>() ?? [],
    hasAdvancedAnalysis:  json['has_advanced_analysis'] ?? false,
    hasSignals:           json['has_signals'] ?? false,
    hasTradingJournal:    json['has_trading_journal'] ?? false,
    hasPrioritySupport:   json['has_priority_support'] ?? false,
    hasAdFree:            json['has_ad_free'] ?? false,
  );
}
