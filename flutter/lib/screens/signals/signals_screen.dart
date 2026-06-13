import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/theme/app_theme.dart';
import '../../providers/signal_provider.dart';
import '../../providers/auth_provider.dart';
import '../../models/signal_model.dart';
import '../../widgets/common_widgets.dart';

class SignalsScreen extends StatefulWidget {
  const SignalsScreen({super.key});

  @override
  State<SignalsScreen> createState() => _SignalsScreenState();
}

class _SignalsScreenState extends State<SignalsScreen> with SingleTickerProviderStateMixin {
  late TabController _tabCtrl;

  @override
  void initState() {
    super.initState();
    _tabCtrl = TabController(length: 5, vsync: this);
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<SignalProvider>().fetchSignals();
    });
  }

  @override
  void dispose() {
    _tabCtrl.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.darkBg,
      appBar: AppBar(
        title: const Text('Trading Signals'),
        bottom: TabBar(
          controller: _tabCtrl,
          isScrollable: true,
          indicatorColor: AppColors.primary,
          labelColor: AppColors.primary,
          unselectedLabelColor: AppColors.textHint,
          tabAlignment: TabAlignment.start,
          labelStyle: const TextStyle(fontWeight: FontWeight.w600, fontSize: 13),
          onTap: (i) {
            final markets = ['all','crypto','forex','stocks','commodities'];
            context.read<SignalProvider>().setMarketFilter(markets[i]);
          },
          tabs: const [
            Tab(text: 'All'),
            Tab(text: '🪙 Crypto'),
            Tab(text: '💱 Forex'),
            Tab(text: '📈 Stocks'),
            Tab(text: '🏅 Commodities'),
          ],
        ),
      ),
      body: Consumer2<SignalProvider, AuthProvider>(
        builder: (_, sp, auth, __) {
          if (sp.loading) {
            return ListView.separated(
              padding: const EdgeInsets.all(16),
              itemCount: 5,
              separatorBuilder: (_, __) => const SizedBox(height: 10),
              itemBuilder: (_, __) => ShimmerBox(height: 90),
            );
          }

          final signals = sp.filteredSignals;
          if (signals.isEmpty) {
            return EmptyState(
              icon: Icons.signal_cellular_alt,
              title: 'No Signals',
              subtitle: 'No active signals in this category',
              actionLabel: 'Refresh',
              onAction: () => sp.fetchSignals(),
            );
          }

          return RefreshIndicator(
            onRefresh: () => sp.fetchSignals(),
            color: AppColors.primary,
            backgroundColor: AppColors.cardBg,
            child: ListView.separated(
              padding: const EdgeInsets.all(16),
              itemCount: signals.length,
              separatorBuilder: (_, __) => const SizedBox(height: 10),
              itemBuilder: (_, i) => _SignalCard(
                signal: signals[i],
                isPremiumUser: auth.isPremium,
              ),
            ),
          );
        },
      ),
    );
  }
}

class _SignalCard extends StatelessWidget {
  final SignalModel signal;
  final bool isPremiumUser;

  const _SignalCard({required this.signal, required this.isPremiumUser});

  @override
  Widget build(BuildContext context) {
    final isBuy  = signal.signalType == 'buy';
    final color  = isBuy ? AppColors.strongBuy : AppColors.strongSell;
    final locked = signal.locked && !isPremiumUser;

    return GestureDetector(
      onTap: () => Navigator.pushNamed(context, '/signal-detail', arguments: signal.id),
      child: AppCard(
        child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
          // Header
          Row(children: [
            Container(
              padding: const EdgeInsets.all(8),
              decoration: BoxDecoration(
                color: color.withOpacity(.12),
                borderRadius: BorderRadius.circular(10),
              ),
              child: Icon(isBuy ? Icons.trending_up : Icons.trending_down,
                color: color, size: 20),
            ),
            const SizedBox(width: 10),
            Expanded(child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
              Row(children: [
                Text(signal.symbol, style: const TextStyle(
                  color: Colors.white, fontWeight: FontWeight.w700, fontSize: 15,
                )),
                const SizedBox(width: 6),
                MarketBadge(type: signal.marketType),
                if (signal.isPremium && !locked) ...[
                  const SizedBox(width: 4),
                  const PremiumBadge(),
                ],
              ]),
              const SizedBox(height: 2),
              Text('${signal.timeframe ?? ''} · Risk: ${signal.riskLevel ?? 'N/A'}',
                style: const TextStyle(color: AppColors.textSecondary, fontSize: 12)),
            ])),
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
              decoration: BoxDecoration(
                color: color.withOpacity(.12),
                borderRadius: BorderRadius.circular(8),
                border: Border.all(color: color.withOpacity(.3)),
              ),
              child: Text(isBuy ? 'BUY' : 'SELL', style: TextStyle(
                color: color, fontWeight: FontWeight.w700, fontSize: 13,
              )),
            ),
          ]),

          if (!locked) ...[
            const Divider(height: 20),
            // Prices
            Row(mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [
              _priceCol('Entry', signal.entryPrice?.toString() ?? '—', AppColors.primary),
              _priceCol('Stop Loss', signal.stopLoss?.toString() ?? '—', AppColors.strongSell),
              _priceCol('TP1', signal.takeProfit1?.toString() ?? '—', AppColors.strongBuy),
              _priceCol('R:R', '1:${signal.riskRewardRatio?.toStringAsFixed(1) ?? '—'}',
                AppColors.accent),
            ]),
          ] else ...[
            const Divider(height: 20),
            Container(
              padding: const EdgeInsets.all(10),
              decoration: BoxDecoration(
                color: const Color(0xFFFFD700).withOpacity(.08),
                borderRadius: BorderRadius.circular(10),
              ),
              child: Row(children: [
                const Icon(Icons.lock_rounded, color: Color(0xFFFFD700), size: 16),
                const SizedBox(width: 8),
                const Expanded(child: Text('Premium signal — upgrade to unlock details',
                  style: TextStyle(color: AppColors.textSecondary, fontSize: 12))),
                TextButton(
                  onPressed: () => Navigator.pushNamed(context, '/subscription'),
                  style: TextButton.styleFrom(
                    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                    minimumSize: Size.zero,
                  ),
                  child: const Text('Upgrade', style: TextStyle(
                    color: Color(0xFFFFD700), fontSize: 12, fontWeight: FontWeight.w600,
                  )),
                ),
              ]),
            ),
          ],
        ]),
      ),
    );
  }

  Widget _priceCol(String label, String value, Color color) {
    return Column(children: [
      Text(label, style: const TextStyle(color: AppColors.textHint, fontSize: 11)),
      const SizedBox(height: 3),
      Text(value, style: TextStyle(color: color, fontWeight: FontWeight.w600, fontSize: 13)),
    ]);
  }
}
