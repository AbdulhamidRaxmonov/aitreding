class UserModel {
  final int id;
  final String name;
  final String email;
  final String? phone;
  final String? avatarUrl;
  final String role;
  final String status;
  final String language;
  final bool isPremium;
  final int remainingFreeAnalyses;
  final SubscriptionInfo? subscription;
  final DateTime? createdAt;

  UserModel({
    required this.id,
    required this.name,
    required this.email,
    this.phone,
    this.avatarUrl,
    required this.role,
    required this.status,
    required this.language,
    required this.isPremium,
    required this.remainingFreeAnalyses,
    this.subscription,
    this.createdAt,
  });

  factory UserModel.fromJson(Map<String, dynamic> json) => UserModel(
    id:                     json['id'],
    name:                   json['name'] ?? '',
    email:                  json['email'] ?? '',
    phone:                  json['phone'],
    avatarUrl:              json['avatar_url'],
    role:                   json['role'] ?? 'user',
    status:                 json['status'] ?? 'active',
    language:               json['language'] ?? 'en',
    isPremium:              json['is_premium'] ?? false,
    remainingFreeAnalyses:  json['remaining_free_analyses'] ?? 0,
    subscription:           json['subscription'] != null
                              ? SubscriptionInfo.fromJson(json['subscription'])
                              : null,
    createdAt: json['created_at'] != null ? DateTime.tryParse(json['created_at']) : null,
  );
}

class SubscriptionInfo {
  final int id;
  final String status;
  final DateTime? endsAt;
  final PlanInfo? plan;

  SubscriptionInfo({required this.id, required this.status, this.endsAt, this.plan});

  factory SubscriptionInfo.fromJson(Map<String, dynamic> json) => SubscriptionInfo(
    id:     json['id'],
    status: json['status'] ?? '',
    endsAt: json['ends_at'] != null ? DateTime.tryParse(json['ends_at']) : null,
    plan:   json['plan'] != null ? PlanInfo.fromJson(json['plan']) : null,
  );
}

class PlanInfo {
  final int id;
  final String name;
  final String slug;

  PlanInfo({required this.id, required this.name, required this.slug});

  factory PlanInfo.fromJson(Map<String, dynamic> json) => PlanInfo(
    id:   json['id'],
    name: json['name'] ?? '',
    slug: json['slug'] ?? '',
  );
}
