import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/theme/app_theme.dart';
import '../../models/plan_model.dart';
import '../../providers/subscription_provider.dart';
import '../../providers/auth_provider.dart';
import '../../widgets/common_widgets.dart';

class SubscriptionScreen extends StatefulWidget {
  const SubscriptionScreen({super.key});

  @override
  State<SubscriptionScreen> createState() => _SubscriptionScreenState();
}

class _SubscriptionScreenState extends State<SubscriptionScreen> {
  int _selectedPlanIndex = 2; // Monthly by default

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<SubscriptionProvider>().fetchPlans();
    });
  }

  Future<void> _subscribe(PlanModel plan) async {
    if (plan.isFree) {
      Navigator.pop(context);
      return;
    }

    final confirmed = await showDialog<bool>(
      context: context,
      builder: (_) => AlertDialog(
        backgroundColor: AppColors.cardBg,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: const Text('Confirm Subscription', style: TextStyle(color: Colors.white)),
        content: Text(
          'Subscribe to ${plan.name} for ${plan.priceLabel}?',
          style: const TextStyle(color: AppColors.textSecondary),
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(context, false),
            child: const Text('Cancel', style: TextStyle(color: AppColors.textSecondary))),
          ElevatedButton(onPressed: () => Navigator.pop(context, true),
            child: const Text('Subscribe')),
        ],
      ),
    );

    if (confirmed != true) return;

    final sp = context.read<SubscriptionProvider>();
    final ok = await sp.subscribe(
      planId: plan.id,
      paymentMethod: 'manual',
      amountPaid: plan.price,
    );

    if (!mounted) return;
    if (ok) {
      await context.read<AuthProvider>().refreshUser();
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(
        content: Text('🎉 Subscription activated!'),
        backgroundColor: AppColors.success,
        behavior: SnackBarBehavior.floating,
      ));
      Navigator.pop(context);
    } else {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(
        content: Text(sp.error ?? 'Failed to subscribe'),
        backgroundColor: AppColors.error,
        behavior: SnackBarBehavior.floating,
      ));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.darkBg,
      appBar: AppBar(
        title: const Text('Premium Plans'),
        leading: IconButton(
          icon: const Icon(Icons.close),
          onPressed: () => Navigator.pop(context),
        ),
      ),
      body: Consumer<SubscriptionProvider>(builder: (_, sp, __) {
        if (sp.loading) {
          return const Center(child: CircularProgressIndicator(color: AppColors.primary));
        }

        final paidPlans = sp.plans.where((p) => !p.isFree).toList();
        if (paidPlans.isEmpty) {
          return const EmptyState(icon: Icons.error_outline, title: 'No plans available');
        }

        return SingleChildScrollView(
          child: Column(children: [
            // Header
            Container(
              width: double.infinity,
              padding: const EdgeInsets.fromLTRB(24, 24, 24, 32),
              decoration: BoxDecoration(
                gradient: LinearGradient(
                  colors: [AppColors.primary.withOpacity(.2), Colors.transparent],
                  begin: Alignment.topCenter,
                  end: Alignment.bottomCenter,
                ),
              ),
              child: Column(children: [
                Container(
                  padding: const EdgeInsets.all(16),
                  decoration: BoxDecoration(
                    gradient: const LinearGradient(colors: [Color(0xFFFFD700), Color(0xFFFFA500)]),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: const Icon(Icons.star, color: Colors.white, size: 32),
                ),
                const SizedBox(height: 16),
                const Text('Unlock Premium', style: TextStyle(
                  color: Colors.white, fontSize: 26, fontWeight: FontWeight.w700,
                )),
                const SizedBox(height: 8),
                const Text('Unlimited AI analyses, premium signals\nand full trading journal access',
                  style: TextStyle(color: AppColors.textSecondary, fontSize: 14, height: 1.5),
                  textAlign: TextAlign.center),
              ]),
            ),

            // Features
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 24),
              child: Column(children: [
                _featureRow(Icons.auto_awesome, 'Unlimited AI Chart Analyses'),
                _featureRow(Icons.bar_chart,    'Premium Trading Signals'),
                _featureRow(Icons.book,         'Unlimited Trading Journal'),
                _featureRow(Icons.balance,      'Risk/Reward & Entry/Exit Levels'),
                _featureRow(Icons.block,        'Ad-Free Experience'),
                _featureRow(Icons.support_agent,'Priority Support'),
              ]),
            ),
            const SizedBox(height: 24),

            // Plan Selection
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 24),
              child: Column(children: [
                const Align(
                  alignment: Alignment.centerLeft,
                  child: Text('Choose Your Plan', style: TextStyle(
                    color: Colors.white, fontWeight: FontWeight.w700, fontSize: 16,
                  )),
                ),
                const SizedBox(height: 12),
                ...paidPlans.asMap().entries.map((e) {
                  final i    = e.key;
                  final plan = e.value;
                  return Padding(
                    padding: const EdgeInsets.only(bottom: 10),
                    child: _PlanCard(
                      plan: plan,
                      isSelected: _selectedPlanIndex == i,
                      onTap: () => setState(() => _selectedPlanIndex = i),
                    ),
                  );
                }),
              ]),
            ),
            const SizedBox(height: 24),

            // CTA
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 24),
              child: Consumer<AuthProvider>(builder: (_, auth, __) {
                if (auth.isPremium) {
                  return AppCard(child: Column(children: [
                    const Icon(Icons.check_circle, color: AppColors.success, size: 32),
                    const SizedBox(height: 8),
                    const Text('You are already Premium!', style: TextStyle(
                      color: Colors.white, fontWeight: FontWeight.w600, fontSize: 16,
                    )),
                    const SizedBox(height: 4),
                    Text(
                      'Expires: ${auth.user?.subscription?.endsAt?.toLocal().toString().split(' ')[0] ?? 'N/A'}',
                      style: const TextStyle(color: AppColors.textSecondary, fontSize: 13),
                    ),
                  ]));
                }

                final plan = paidPlans.length > _selectedPlanIndex
                    ? paidPlans[_selectedPlanIndex]
                    : paidPlans.first;
                return AppButton(
                  label: 'Start ${plan.name} — ${plan.priceLabel}',
                  width: double.infinity,
                  loading: sp.loading,
                  icon: Icons.lock_open,
                  onPressed: () => _subscribe(plan),
                );
              }),
            ),
            const SizedBox(height: 12),
            const Text('Cancel anytime · No hidden fees',
              style: TextStyle(color: AppColors.textHint, fontSize: 12)),
            const SizedBox(height: 40),
          ]),
        );
      }),
    );
  }

  Widget _featureRow(IconData icon, String label) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 5),
      child: Row(children: [
        Container(
          padding: const EdgeInsets.all(6),
          decoration: BoxDecoration(
            color: AppColors.primary.withOpacity(.1),
            borderRadius: BorderRadius.circular(8),
          ),
          child: Icon(icon, color: AppColors.primary, size: 16),
        ),
        const SizedBox(width: 12),
        Text(label, style: const TextStyle(color: AppColors.textSecondary, fontSize: 14)),
      ]),
    );
  }
}

class _PlanCard extends StatelessWidget {
  final PlanModel plan;
  final bool isSelected;
  final VoidCallback onTap;

  const _PlanCard({required this.plan, required this.isSelected, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 200),
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: isSelected ? AppColors.primary.withOpacity(.1) : AppColors.cardBg,
          borderRadius: BorderRadius.circular(14),
          border: Border.all(
            color: isSelected ? AppColors.primary : AppColors.divider,
            width: isSelected ? 2 : 1,
          ),
        ),
        child: Row(children: [
          // Radio
          Container(
            width: 20, height: 20,
            decoration: BoxDecoration(
              shape: BoxShape.circle,
              border: Border.all(
                color: isSelected ? AppColors.primary : AppColors.textHint,
                width: 2,
              ),
              color: isSelected ? AppColors.primary : Colors.transparent,
            ),
            child: isSelected
                ? const Icon(Icons.check, size: 12, color: Colors.white)
                : null,
          ),
          const SizedBox(width: 12),

          // Plan Info
          Expanded(child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
            Row(children: [
              Text(plan.name, style: const TextStyle(
                color: Colors.white, fontWeight: FontWeight.w700, fontSize: 15,
              )),
              const SizedBox(width: 8),
              if (plan.isPopular)
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                  decoration: BoxDecoration(
                    gradient: const LinearGradient(colors: [AppColors.primary, Color(0xFF9C8FFF)]),
                    borderRadius: BorderRadius.circular(10),
                  ),
                  child: const Text('POPULAR', style: TextStyle(
                    color: Colors.white, fontSize: 9, fontWeight: FontWeight.w700,
                  )),
                ),
            ]),
            const SizedBox(height: 3),
            Text(plan.description ?? '', style: const TextStyle(
              color: AppColors.textSecondary, fontSize: 12,
            ), maxLines: 1, overflow: TextOverflow.ellipsis),
          ])),

          // Price
          Column(crossAxisAlignment: CrossAxisAlignment.end, children: [
            Text(
              '\$${plan.price.toStringAsFixed(2)}',
              style: const TextStyle(
                color: Colors.white, fontWeight: FontWeight.w700, fontSize: 18,
              ),
            ),
            Text('/${plan.interval}', style: const TextStyle(
              color: AppColors.textSecondary, fontSize: 12,
            )),
          ]),
        ]),
      ),
    );
  }
}
