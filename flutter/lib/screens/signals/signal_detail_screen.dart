import 'package:flutter/material.dart';
import 'package:cached_network_image/cached_network_image.dart';
import 'package:provider/provider.dart';
import '../../core/theme/app_theme.dart';
import '../../models/signal_model.dart';
import '../../providers/signal_provider.dart';
import '../../providers/auth_provider.dart';
import '../../widgets/common_widgets.dart';

class SignalDetailScreen extends StatefulWidget {
  final int signalId;
  const SignalDetailScreen({super.key, required this.signalId});

  @override
  State<SignalDetailScreen> createState() => _SignalDetailScreenState();
}

class _SignalDetailScreenState extends State<SignalDetailScreen> {
  SignalModel? _signal;
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    final s = await context.read<SignalProvider>().getSignal(widget.signalId);
    if (mounted) setState(() { _signal = s; _loading = false; });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.darkBg,
      appBar: AppBar(title: Text(_signal?.symbol ?? 'Signal')),
      body: _loading
          ? const Center(child: CircularProgressIndicator(color: AppColors.primary))
          : _signal == null
              ? const EmptyState(icon: Icons.error_outline, title: 'Signal not found')
              : _buildContent(),
    );
  }

  Widget _buildContent() {
    final s         = _signal!;
    final isBuy     = s.signalType == 'buy';
    final color     = isBuy ? AppColors.strongBuy : AppColors.strongSell;
    final isPremium = context.read<AuthProvider>().isPremium;

    return SingleChildScrollView(
      padding: const EdgeInsets.all(20),
      child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [

        // Signal Header Card
        Container(
          padding: const EdgeInsets.all(20),
          decoration: BoxDecoration(
            gradient: LinearGradient(
              colors: [color.withOpacity(.15), color.withOpacity(.05)],
            ),
            borderRadius: BorderRadius.circular(16),
            border: Border.all(color: color.withOpacity(.3)),
          ),
          child: Row(children: [
            Container(
              padding: const EdgeInsets.all(14),
              decoration: BoxDecoration(
                color: color.withOpacity(.15),
                borderRadius: BorderRadius.circular(14),
              ),
              child: Icon(isBuy ? Icons.trending_up : Icons.trending_down, color: color, size: 28),
            ),
            const SizedBox(width: 16),
            Expanded(child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
              Text(s.symbol, style: const TextStyle(
                color: Colors.white, fontSize: 24, fontWeight: FontWeight.w700,
              )),
              const SizedBox(height: 4),
              Row(children: [
                MarketBadge(type: s.marketType),
                const SizedBox(width: 8),
                if (s.timeframe != null) Container(
                  padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 2),
                  decoration: BoxDecoration(
                    color: AppColors.surfaceBg, borderRadius: BorderRadius.circular(5),
                  ),
                  child: Text(s.timeframe!, style: const TextStyle(
                    color: AppColors.textSecondary, fontSize: 11,
                  )),
                ),
              ]),
            ])),
            Column(crossAxisAlignment: CrossAxisAlignment.end, children: [
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 8),
                decoration: BoxDecoration(
                  color: color.withOpacity(.15),
                  borderRadius: BorderRadius.circular(10),
                  border: Border.all(color: color.withOpacity(.4)),
                ),
                child: Text(isBuy ? '⬆ BUY' : '⬇ SELL', style: TextStyle(
                  color: color, fontWeight: FontWeight.w700, fontSize: 16,
                )),
              ),
              const SizedBox(height: 6),
              if (s.riskLevel != null)
                Text('${s.riskLevel!.toUpperCase()} RISK',
                  style: TextStyle(color: color.withOpacity(.7), fontSize: 11, fontWeight: FontWeight.w600)),
            ]),
          ]),
        ),
        const SizedBox(height: 16),

        // Price Levels
        if (!s.locked || isPremium) ...[
          AppCard(child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
            const Text('Price Levels', style: TextStyle(
              color: Colors.white, fontWeight: FontWeight.w700, fontSize: 14,
            )),
            const SizedBox(height: 16),
            _priceRow('Entry Price', s.entryPrice, AppColors.primary),
            const Divider(height: 20),
            _priceRow('Stop Loss', s.stopLoss, AppColors.strongSell),
            if (s.takeProfit1 != null) ...[
              const Divider(height: 20),
              _priceRow('Take Profit 1', s.takeProfit1, AppColors.strongBuy),
            ],
            if (s.takeProfit2 != null) ...[
              const Divider(height: 20),
              _priceRow('Take Profit 2', s.takeProfit2, AppColors.strongBuy),
            ],
            if (s.takeProfit3 != null) ...[
              const Divider(height: 20),
              _priceRow('Take Profit 3', s.takeProfit3, AppColors.strongBuy),
            ],
            if (s.riskRewardRatio != null) ...[
              const Divider(height: 20),
              Row(mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [
                const Text('Risk/Reward', style: TextStyle(color: AppColors.textSecondary)),
                Text('1 : ${s.riskRewardRatio!.toStringAsFixed(1)}', style: const TextStyle(
                  color: AppColors.accent, fontWeight: FontWeight.w700, fontSize: 15,
                )),
              ]),
            ],
          ])),
          const SizedBox(height: 12),
        ] else ...[
          // Locked
          AppCard(
            color: AppColors.cardBg,
            child: Column(children: [
              const Icon(Icons.lock_rounded, color: Color(0xFFFFD700), size: 40),
              const SizedBox(height: 12),
              const Text('Premium Signal', style: TextStyle(
                color: Colors.white, fontWeight: FontWeight.w700, fontSize: 16,
              )),
              const SizedBox(height: 8),
              const Text('Upgrade to Premium to access full signal details including Entry, SL, and TP levels.',
                style: TextStyle(color: AppColors.textSecondary, fontSize: 13),
                textAlign: TextAlign.center),
              const SizedBox(height: 16),
              AppButton(
                label: 'Upgrade to Premium',
                icon: Icons.star,
                color: const Color(0xFFFFD700),
                onPressed: () => Navigator.pushNamed(context, '/subscription'),
              ),
            ]),
          ),
          const SizedBox(height: 12),
        ],

        // Chart Image
        if (s.chartImageUrl != null) ...[
          ClipRRect(
            borderRadius: BorderRadius.circular(12),
            child: CachedNetworkImage(
              imageUrl: s.chartImageUrl!,
              width: double.infinity, height: 180, fit: BoxFit.cover,
              placeholder: (_, __) => Container(height: 180, color: AppColors.cardBg),
              errorWidget: (_, __, ___) => const SizedBox.shrink(),
            ),
          ),
          const SizedBox(height: 12),
        ],

        // Analysis
        if (s.analysis != null && s.analysis!.isNotEmpty) ...[
          AppCard(child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
            const Row(children: [
              Icon(Icons.analytics_outlined, color: AppColors.primary, size: 16),
              SizedBox(width: 6),
              Text('Analysis', style: TextStyle(
                color: AppColors.primary, fontWeight: FontWeight.w600,
              )),
            ]),
            const SizedBox(height: 10),
            Text(
              s.locked && !isPremium
                  ? 'Upgrade to Premium to view full analysis details.'
                  : s.analysis!,
              style: const TextStyle(color: AppColors.textSecondary, fontSize: 13, height: 1.6),
            ),
          ])),
        ],

        // Result (if closed)
        if (s.isClosed && s.resultPercentage != null) ...[
          const SizedBox(height: 12),
          Container(
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: (s.resultPercentage! > 0 ? AppColors.strongBuy : AppColors.strongSell)
                  .withOpacity(.1),
              borderRadius: BorderRadius.circular(12),
              border: Border.all(
                color: (s.resultPercentage! > 0 ? AppColors.strongBuy : AppColors.strongSell)
                    .withOpacity(.3),
              ),
            ),
            child: Row(children: [
              Icon(
                s.resultPercentage! > 0 ? Icons.check_circle : Icons.cancel,
                color: s.resultPercentage! > 0 ? AppColors.strongBuy : AppColors.strongSell,
              ),
              const SizedBox(width: 10),
              Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                Text('Signal Closed', style: const TextStyle(
                  color: AppColors.textSecondary, fontSize: 12,
                )),
                Text(
                  '${s.resultPercentage! > 0 ? '+' : ''}${s.resultPercentage!.toStringAsFixed(2)}%',
                  style: TextStyle(
                    color: s.resultPercentage! > 0 ? AppColors.strongBuy : AppColors.strongSell,
                    fontWeight: FontWeight.w700, fontSize: 18,
                  ),
                ),
              ]),
            ]),
          ),
        ],
        const SizedBox(height: 80),
      ]),
    );
  }

  Widget _priceRow(String label, double? price, Color color) {
    return Row(mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [
      Text(label, style: const TextStyle(color: AppColors.textSecondary, fontSize: 14)),
      Text(
        price != null ? price.toStringAsFixed(price < 10 ? 5 : 2) : '—',
        style: TextStyle(color: color, fontWeight: FontWeight.w700, fontSize: 15),
      ),
    ]);
  }
}
