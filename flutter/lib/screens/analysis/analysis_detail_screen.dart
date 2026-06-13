import 'package:flutter/material.dart';
import 'package:cached_network_image/cached_network_image.dart';
import 'package:provider/provider.dart';
import '../../core/theme/app_theme.dart';
import '../../models/analysis_model.dart';
import '../../providers/analysis_provider.dart';
import '../../widgets/common_widgets.dart';

class AnalysisDetailScreen extends StatefulWidget {
  final int analysisId;
  const AnalysisDetailScreen({super.key, required this.analysisId});

  @override
  State<AnalysisDetailScreen> createState() => _AnalysisDetailScreenState();
}

class _AnalysisDetailScreenState extends State<AnalysisDetailScreen> {
  AnalysisModel? _analysis;
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    final ap = context.read<AnalysisProvider>();
    // Check if already in list
    final cached = ap.analyses.where((a) => a.id == widget.analysisId).firstOrNull;
    if (cached != null) {
      setState(() { _analysis = cached; _loading = false; });
    } else {
      final a = await ap.getAnalysis(widget.analysisId);
      if (mounted) setState(() { _analysis = a; _loading = false; });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.darkBg,
      appBar: AppBar(
        title: Text(_analysis?.symbol ?? 'Analysis Result'),
        actions: [
          if (_analysis != null)
            IconButton(
              icon: const Icon(Icons.share_outlined),
              onPressed: () {},
            ),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator(color: AppColors.primary))
          : _analysis == null
              ? const EmptyState(icon: Icons.error_outline, title: 'Analysis not found')
              : _buildContent(),
    );
  }

  Widget _buildContent() {
    final a = _analysis!;
    return SingleChildScrollView(
      padding: const EdgeInsets.all(20),
      child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [

        // Chart Image
        ClipRRect(
          borderRadius: BorderRadius.circular(16),
          child: CachedNetworkImage(
            imageUrl: a.imageUrl,
            width: double.infinity,
            height: 200,
            fit: BoxFit.cover,
            placeholder: (_, __) => Container(
              height: 200, color: AppColors.cardBg,
              child: const Center(child: CircularProgressIndicator(color: AppColors.primary)),
            ),
            errorWidget: (_, __, ___) => Container(
              height: 200, color: AppColors.cardBg,
              child: const Center(child: Icon(Icons.image_not_supported_outlined,
                color: AppColors.textHint, size: 40)),
            ),
          ),
        ),
        const SizedBox(height: 16),

        // Header Info
        Row(children: [
          MarketBadge(type: a.marketType),
          const SizedBox(width: 8),
          if (a.symbol != null) Text(a.symbol!, style: const TextStyle(
            color: Colors.white, fontWeight: FontWeight.w700, fontSize: 16,
          )),
          if (a.timeframe != null) ...[
            const SizedBox(width: 6),
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 2),
              decoration: BoxDecoration(
                color: AppColors.surfaceBg,
                borderRadius: BorderRadius.circular(5),
              ),
              child: Text(a.timeframe!, style: const TextStyle(
                color: AppColors.textSecondary, fontSize: 11,
              )),
            ),
          ],
          const Spacer(),
          SignalBadge(signal: a.signal),
        ]),
        const SizedBox(height: 12),

        // Confidence
        if (a.confidenceScore != null) ...[
          ConfidenceBar(score: a.confidenceScore!),
          const SizedBox(height: 16),
        ],

        // Summary
        if (a.summary != null && a.summary!.isNotEmpty) ...[
          AppCard(child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
            const Row(children: [
              Icon(Icons.summarize_outlined, color: AppColors.primary, size: 16),
              SizedBox(width: 6),
              Text('Summary', style: TextStyle(
                color: AppColors.primary, fontWeight: FontWeight.w600, fontSize: 13,
              )),
            ]),
            const SizedBox(height: 8),
            Text(a.summary!, style: const TextStyle(
              color: AppColors.textSecondary, fontSize: 14, height: 1.6,
            )),
          ])),
          const SizedBox(height: 12),
        ],

        // Key Levels
        if (a.entryPoints != null || a.stopLoss != null || a.takeProfit != null)
          _keyLevelsCard(a),

        // Analysis Sections
        ..._buildSections(a),

        // Recommendation
        if (a.recommendation != null && a.recommendation!.isNotEmpty) ...[
          const SizedBox(height: 12),
          Container(
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              gradient: LinearGradient(
                colors: [AppColors.primary.withOpacity(.15), AppColors.primary.withOpacity(.05)],
              ),
              borderRadius: BorderRadius.circular(16),
              border: Border.all(color: AppColors.primary.withOpacity(.3)),
            ),
            child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
              const Row(children: [
                Icon(Icons.lightbulb_outline, color: AppColors.accent, size: 18),
                SizedBox(width: 8),
                Text('AI Recommendation', style: TextStyle(
                  color: AppColors.accent, fontWeight: FontWeight.w700, fontSize: 14,
                )),
              ]),
              const SizedBox(height: 8),
              Text(a.recommendation!, style: const TextStyle(
                color: Colors.white, fontSize: 14, height: 1.6,
              )),
            ]),
          ),
        ],
        const SizedBox(height: 80),
      ]),
    );
  }

  Widget _keyLevelsCard(AnalysisModel a) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: AppCard(child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
        const Text('Key Levels', style: TextStyle(
          color: Colors.white, fontWeight: FontWeight.w600, fontSize: 14,
        )),
        const SizedBox(height: 12),
        Row(children: [
          if (a.entryPoints != null)
            Expanded(child: _levelItem('Entry', a.entryPoints!, AppColors.primary)),
          if (a.stopLoss != null) ...[
            const SizedBox(width: 8),
            Expanded(child: _levelItem('Stop Loss', a.stopLoss!, AppColors.strongSell)),
          ],
          if (a.takeProfit != null) ...[
            const SizedBox(width: 8),
            Expanded(child: _levelItem('Take Profit', a.takeProfit!, AppColors.strongBuy)),
          ],
        ]),
        if (a.riskRewardRatio != null) ...[
          const SizedBox(height: 12),
          Row(children: [
            const Icon(Icons.balance, color: AppColors.textSecondary, size: 14),
            const SizedBox(width: 6),
            const Text('Risk/Reward: ', style: TextStyle(color: AppColors.textSecondary, fontSize: 13)),
            Text(a.riskRewardRatio!, style: const TextStyle(
              color: Colors.white, fontWeight: FontWeight.w600, fontSize: 13,
            )),
          ]),
        ],
      ])),
    );
  }

  Widget _levelItem(String label, String value, Color color) {
    return Container(
      padding: const EdgeInsets.all(10),
      decoration: BoxDecoration(
        color: color.withOpacity(.08),
        borderRadius: BorderRadius.circular(10),
        border: Border.all(color: color.withOpacity(.2)),
      ),
      child: Column(children: [
        Text(label, style: TextStyle(color: color, fontSize: 11, fontWeight: FontWeight.w600)),
        const SizedBox(height: 4),
        Text(value, style: const TextStyle(color: Colors.white, fontSize: 12),
          textAlign: TextAlign.center, maxLines: 2, overflow: TextOverflow.ellipsis),
      ]),
    );
  }

  List<Widget> _buildSections(AnalysisModel a) {
    final sections = [
      ('Trend Analysis',    Icons.trending_up,          a.trendAnalysis),
      ('Support & Resistance', Icons.horizontal_rule,   a.supportResistance),
      ('Patterns Detected', Icons.pattern,              a.patternsDetected),
      ('Indicators',        Icons.bar_chart,            a.indicatorsAnalysis),
    ];

    return sections
        .where((s) => s.$3 != null && s.$3!.isNotEmpty)
        .map((s) => Padding(
          padding: const EdgeInsets.only(bottom: 12),
          child: AppCard(child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
            Row(children: [
              Icon(s.$2, color: AppColors.primary, size: 16),
              const SizedBox(width: 6),
              Text(s.$1, style: const TextStyle(
                color: AppColors.primary, fontWeight: FontWeight.w600, fontSize: 13,
              )),
            ]),
            const SizedBox(height: 8),
            Text(s.$3!, style: const TextStyle(
              color: AppColors.textSecondary, fontSize: 13, height: 1.6,
            )),
          ])),
        ))
        .toList();
  }
}
