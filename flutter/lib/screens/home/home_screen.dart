import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:cached_network_image/cached_network_image.dart';
import '../../core/theme/app_theme.dart';
import '../../providers/auth_provider.dart';
import '../../providers/analysis_provider.dart';
import '../../providers/signal_provider.dart';
import '../../widgets/common_widgets.dart';
import '../../models/analysis_model.dart';
import '../../models/signal_model.dart';
import 'package:intl/intl.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) => _loadData());
  }

  Future<void> _loadData() async {
    await Future.wait([
      context.read<AnalysisProvider>().fetchAnalyses(),
      context.read<SignalProvider>().fetchSignals(),
    ]);
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.darkBg,
      body: SafeArea(
        child: RefreshIndicator(
          onRefresh: _loadData,
          color: AppColors.primary,
          backgroundColor: AppColors.cardBg,
          child: CustomScrollView(
            slivers: [
              SliverToBoxAdapter(child: _header()),
              SliverToBoxAdapter(child: _statsRow()),
              SliverToBoxAdapter(child: _marketTicker()),
              SliverToBoxAdapter(child: _recentAnalyses()),
              SliverToBoxAdapter(child: _recentSignals()),
              const SliverToBoxAdapter(child: SizedBox(height: 100)),
            ],
          ),
        ),
      ),
    );
  }

  Widget _header() {
    return Consumer<AuthProvider>(builder: (_, auth, __) {
      final user = auth.user;
      return Padding(
        padding: const EdgeInsets.fromLTRB(20, 16, 20, 0),
        child: Row(children: [
          Expanded(
            child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
              Text('Good ${_greeting()}, 👋', style: const TextStyle(
                color: AppColors.textSecondary, fontSize: 13,
              )),
              const SizedBox(height: 2),
              Text(user?.name ?? 'Trader', style: const TextStyle(
                color: Colors.white, fontSize: 22, fontWeight: FontWeight.w700,
              )),
            ]),
          ),
          // Premium badge or upgrade button
          if (user?.isPremium == true)
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
              decoration: BoxDecoration(
                gradient: const LinearGradient(colors: [Color(0xFFFFD700), Color(0xFFFFA500)]),
                borderRadius: BorderRadius.circular(20),
              ),
              child: const Row(mainAxisSize: MainAxisSize.min, children: [
                Icon(Icons.star, size: 14, color: Colors.white),
                SizedBox(width: 4),
                Text('Premium', style: TextStyle(
                  color: Colors.white, fontSize: 12, fontWeight: FontWeight.w700,
                )),
              ]),
            )
          else
            GestureDetector(
              onTap: () => Navigator.pushNamed(context, '/subscription'),
              child: Container(
                padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                decoration: BoxDecoration(
                  color: AppColors.primary.withOpacity(.15),
                  borderRadius: BorderRadius.circular(20),
                  border: Border.all(color: AppColors.primary.withOpacity(.4)),
                ),
                child: const Row(mainAxisSize: MainAxisSize.min, children: [
                  Icon(Icons.upgrade, size: 14, color: AppColors.primary),
                  SizedBox(width: 4),
                  Text('Upgrade', style: TextStyle(
                    color: AppColors.primary, fontSize: 12, fontWeight: FontWeight.w600,
                  )),
                ]),
              ),
            ),
        ]),
      );
    });
  }

  Widget _statsRow() {
    return Consumer2<AuthProvider, AnalysisProvider>(
      builder: (_, auth, ap, __) {
        final remaining = auth.user?.remainingFreeAnalyses ?? 0;
        final isPremium = auth.user?.isPremium ?? false;
        return Padding(
          padding: const EdgeInsets.fromLTRB(20, 20, 20, 0),
          child: Row(children: [
            Expanded(child: _statCard(
              icon: Icons.bar_chart,
              color: AppColors.primary,
              label: 'Today\'s Analyses',
              value: isPremium ? '∞' : '$remaining left',
            )),
            const SizedBox(width: 12),
            Expanded(child: _statCard(
              icon: Icons.history,
              color: AppColors.secondary,
              label: 'Total Analyses',
              value: '${ap.analyses.length}',
            )),
            const SizedBox(width: 12),
            Expanded(child: _statCard(
              icon: Icons.trending_up,
              color: AppColors.accent,
              label: 'Active Signals',
              value: '${context.read<SignalProvider>().signals.length}',
            )),
          ]),
        );
      },
    );
  }

  Widget _statCard({required IconData icon, required Color color,
      required String label, required String value}) {
    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: AppColors.cardBg,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: AppColors.divider, width: .8),
      ),
      child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
        Icon(icon, color: color, size: 20),
        const SizedBox(height: 8),
        Text(value, style: const TextStyle(
          color: Colors.white, fontSize: 18, fontWeight: FontWeight.w700,
        )),
        const SizedBox(height: 2),
        Text(label, style: const TextStyle(
          color: AppColors.textSecondary, fontSize: 10,
        ), maxLines: 1, overflow: TextOverflow.ellipsis),
      ]),
    );
  }

  Widget _marketTicker() {
    final items = [
      {'symbol': 'BTC/USDT', 'price': '\$67,500', 'change': '+2.34%', 'up': true},
      {'symbol': 'ETH/USDT', 'price': '\$3,210',  'change': '+1.87%', 'up': true},
      {'symbol': 'EUR/USD',  'price': '1.0852',   'change': '-0.12%', 'up': false},
      {'symbol': 'XAU/USD',  'price': '\$2,310',  'change': '+0.45%', 'up': true},
      {'symbol': 'BNB/USDT', 'price': '\$580',    'change': '-0.54%', 'up': false},
    ];

    return Padding(
      padding: const EdgeInsets.only(top: 20),
      child: SizedBox(
        height: 56,
        child: ListView.separated(
          scrollDirection: Axis.horizontal,
          padding: const EdgeInsets.symmetric(horizontal: 20),
          itemCount: items.length,
          separatorBuilder: (_, __) => const SizedBox(width: 10),
          itemBuilder: (_, i) {
            final item  = items[i];
            final isUp  = item['up'] as bool;
            return Container(
              padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 8),
              decoration: BoxDecoration(
                color: AppColors.cardBg,
                borderRadius: BorderRadius.circular(12),
                border: Border.all(color: AppColors.divider, width: .8),
              ),
              child: Row(children: [
                Text(item['symbol'] as String, style: const TextStyle(
                  color: Colors.white, fontSize: 12, fontWeight: FontWeight.w600,
                )),
                const SizedBox(width: 8),
                Column(mainAxisAlignment: MainAxisAlignment.center, children: [
                  Text(item['price'] as String, style: const TextStyle(
                    color: AppColors.textSecondary, fontSize: 11,
                  )),
                  Text(item['change'] as String, style: TextStyle(
                    color: isUp ? AppColors.strongBuy : AppColors.strongSell,
                    fontSize: 11, fontWeight: FontWeight.w600,
                  )),
                ]),
              ]),
            );
          },
        ),
      ),
    );
  }

  Widget _recentAnalyses() {
    return Consumer<AnalysisProvider>(builder: (_, ap, __) {
      return Padding(
        padding: const EdgeInsets.fromLTRB(20, 24, 20, 0),
        child: Column(children: [
          SectionTitle(
            title: 'Recent Analyses',
            action: 'See All',
            onAction: () {},
          ),
          const SizedBox(height: 12),
          if (ap.loading)
            Column(children: List.generate(2, (_) => Padding(
              padding: const EdgeInsets.only(bottom: 10),
              child: ShimmerBox(height: 80),
            )))
          else if (ap.analyses.isEmpty)
            AppCard(child: Center(
              child: Padding(
                padding: const EdgeInsets.all(20),
                child: Column(children: [
                  const Icon(Icons.add_photo_alternate_outlined,
                    color: AppColors.primary, size: 36),
                  const SizedBox(height: 10),
                  const Text('No analyses yet', style: TextStyle(
                    color: Colors.white, fontWeight: FontWeight.w600,
                  )),
                  const SizedBox(height: 4),
                  const Text('Upload your first chart to get started',
                    style: TextStyle(color: AppColors.textSecondary, fontSize: 12),
                    textAlign: TextAlign.center),
                ]),
              ),
            ))
          else
            ...ap.analyses.take(3).map((a) => Padding(
              padding: const EdgeInsets.only(bottom: 10),
              child: _analysisCard(a),
            )),
        ]),
      );
    });
  }

  Widget _analysisCard(AnalysisModel a) {
    return GestureDetector(
      onTap: () => Navigator.pushNamed(context, '/analysis-detail', arguments: a.id),
      child: AppCard(
        padding: const EdgeInsets.all(12),
        child: Row(children: [
          ClipRRect(
            borderRadius: BorderRadius.circular(10),
            child: CachedNetworkImage(
              imageUrl: a.imageUrl,
              width: 64, height: 48, fit: BoxFit.cover,
              placeholder: (_, __) => Container(color: AppColors.surfaceBg),
              errorWidget: (_, __, ___) => Container(
                color: AppColors.surfaceBg,
                child: const Icon(Icons.image_not_supported_outlined,
                  color: AppColors.textHint, size: 20),
              ),
            ),
          ),
          const SizedBox(width: 12),
          Expanded(child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
            Row(children: [
              Text(a.symbol ?? a.marketType.toUpperCase(),
                style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w600, fontSize: 14)),
              const SizedBox(width: 6),
              MarketBadge(type: a.marketType),
            ]),
            const SizedBox(height: 4),
            Text(a.summary ?? 'Analysis completed',
              maxLines: 1, overflow: TextOverflow.ellipsis,
              style: const TextStyle(color: AppColors.textSecondary, fontSize: 12)),
            const SizedBox(height: 4),
            Text(
              a.createdAt != null ? DateFormat('MMM d, HH:mm').format(a.createdAt!) : '',
              style: const TextStyle(color: AppColors.textHint, fontSize: 11),
            ),
          ])),
          const SizedBox(width: 8),
          SignalBadge(signal: a.signal),
        ]),
      ),
    );
  }

  Widget _recentSignals() {
    return Consumer<SignalProvider>(builder: (_, sp, __) {
      final signals = sp.signals.take(3).toList();
      return Padding(
        padding: const EdgeInsets.fromLTRB(20, 24, 20, 0),
        child: Column(children: [
          SectionTitle(
            title: 'Live Signals',
            action: 'See All',
            onAction: () {},
          ),
          const SizedBox(height: 12),
          ...signals.map((s) => Padding(
            padding: const EdgeInsets.only(bottom: 10),
            child: _signalCard(s),
          )),
        ]),
      );
    });
  }

  Widget _signalCard(SignalModel s) {
    final isBuy  = s.signalType == 'buy';
    final color  = isBuy ? AppColors.strongBuy : AppColors.strongSell;
    return GestureDetector(
      onTap: () => Navigator.pushNamed(context, '/signal-detail', arguments: s.id),
      child: AppCard(
        padding: const EdgeInsets.all(14),
        child: Row(children: [
          Container(
            width: 44, height: 44,
            decoration: BoxDecoration(
              color: color.withOpacity(.12),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Icon(isBuy ? Icons.trending_up : Icons.trending_down, color: color, size: 22),
          ),
          const SizedBox(width: 12),
          Expanded(child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
            Row(children: [
              Text(s.symbol, style: const TextStyle(
                color: Colors.white, fontWeight: FontWeight.w700, fontSize: 15,
              )),
              const SizedBox(width: 6),
              MarketBadge(type: s.marketType),
              if (s.isPremium) ...[
                const SizedBox(width: 4),
                const PremiumBadge(),
              ],
            ]),
            const SizedBox(height: 3),
            Text('${s.timeframe ?? ''} · RR: 1:${s.riskRewardRatio?.toStringAsFixed(1) ?? '—'}',
              style: const TextStyle(color: AppColors.textSecondary, fontSize: 12)),
          ])),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
            decoration: BoxDecoration(
              color: color.withOpacity(.12),
              borderRadius: BorderRadius.circular(8),
            ),
            child: Text(
              isBuy ? 'BUY' : 'SELL',
              style: TextStyle(color: color, fontWeight: FontWeight.w700, fontSize: 13),
            ),
          ),
        ]),
      ),
    );
  }

  String _greeting() {
    final h = DateTime.now().hour;
    if (h < 12) return 'morning';
    if (h < 17) return 'afternoon';
    return 'evening';
  }
}
