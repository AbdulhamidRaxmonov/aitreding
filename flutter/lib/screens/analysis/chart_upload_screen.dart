import 'dart:io';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'package:provider/provider.dart';
import '../../core/theme/app_theme.dart';
import '../../providers/analysis_provider.dart';
import '../../providers/auth_provider.dart';
import '../../widgets/common_widgets.dart';

class ChartUploadScreen extends StatefulWidget {
  const ChartUploadScreen({super.key});

  @override
  State<ChartUploadScreen> createState() => _ChartUploadScreenState();
}

class _ChartUploadScreenState extends State<ChartUploadScreen> {
  File?   _image;
  String  _marketType = 'crypto';
  String  _tradeType  = 'spot';
  String? _symbol;
  String? _timeframe;
  final _symbolCtrl = TextEditingController();

  final _picker = ImagePicker();

  @override
  void dispose() {
    _symbolCtrl.dispose();
    super.dispose();
  }

  Future<void> _pickImage(ImageSource source) async {
    final picked = await _picker.pickImage(
      source: source, imageQuality: 85, maxWidth: 1920,
    );
    if (picked != null) setState(() => _image = File(picked.path));
  }

  Future<void> _analyze() async {
    if (_image == null) {
      _showSnack('Please select a chart image first', isError: true);
      return;
    }

    final ap   = context.read<AnalysisProvider>();
    final auth = context.read<AuthProvider>();

    if (!auth.isPremium && (auth.user?.remainingFreeAnalyses ?? 0) <= 0) {
      _showUpgradeDialog();
      return;
    }

    final result = await ap.analyzeChart(
      imagePath:   _image!.path,
      marketType:  _marketType,
      symbol:      _symbolCtrl.text.trim().isEmpty ? null : _symbolCtrl.text.trim().toUpperCase(),
      timeframe:   _timeframe,
      tradeType:   _tradeType,
    );

    if (!mounted) return;

    if (ap.error == 'upgrade_required') {
      _showUpgradeDialog();
    } else if (result != null) {
      Navigator.pushNamed(context, '/analysis-detail', arguments: result.id);
    } else if (ap.error != null) {
      _showSnack(ap.error!, isError: true);
    }
  }

  void _showUpgradeDialog() {
    showDialog(
      context: context,
      builder: (_) => AlertDialog(
        backgroundColor: AppColors.cardBg,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: const Row(children: [
          Icon(Icons.star, color: Color(0xFFFFD700)),
          SizedBox(width: 8),
          Text('Upgrade to Premium', style: TextStyle(color: Colors.white, fontSize: 18)),
        ]),
        content: const Text(
          'You\'ve reached your daily free limit.\nUpgrade to Premium for unlimited analyses.',
          style: TextStyle(color: AppColors.textSecondary),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('Later', style: TextStyle(color: AppColors.textSecondary)),
          ),
          ElevatedButton(
            onPressed: () {
              Navigator.pop(context);
              Navigator.pushNamed(context, '/subscription');
            },
            child: const Text('Upgrade Now'),
          ),
        ],
      ),
    );
  }

  void _showSnack(String msg, {bool isError = false}) {
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(
      content: Text(msg),
      backgroundColor: isError ? AppColors.error : AppColors.success,
      behavior: SnackBarBehavior.floating,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
    ));
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.darkBg,
      appBar: AppBar(
        title: const Text('Analyze Chart'),
        actions: [
          Consumer<AuthProvider>(builder: (_, auth, __) {
            if (auth.isPremium) return const SizedBox.shrink();
            return Padding(
              padding: const EdgeInsets.only(right: 12),
              child: Center(child: Container(
                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                decoration: BoxDecoration(
                  color: AppColors.primary.withOpacity(.15),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Text(
                  '${auth.user?.remainingFreeAnalyses ?? 0} left',
                  style: const TextStyle(color: AppColors.primary, fontSize: 12, fontWeight: FontWeight.w600),
                ),
              )),
            );
          }),
        ],
      ),
      body: Consumer<AnalysisProvider>(
        builder: (_, ap, __) => SingleChildScrollView(
          padding: const EdgeInsets.all(20),
          child: Column(children: [
            // Upload Area
            GestureDetector(
              onTap: () => _showImageSourceSheet(),
              child: AnimatedContainer(
                duration: const Duration(milliseconds: 300),
                height: 200,
                width: double.infinity,
                decoration: BoxDecoration(
                  color: _image != null ? Colors.transparent : AppColors.cardBg,
                  borderRadius: BorderRadius.circular(16),
                  border: Border.all(
                    color: _image != null ? AppColors.primary : AppColors.divider,
                    width: _image != null ? 2 : 1,
                    style: _image != null ? BorderStyle.solid : BorderStyle.solid,
                  ),
                ),
                child: _image != null
                    ? Stack(children: [
                        ClipRRect(
                          borderRadius: BorderRadius.circular(14),
                          child: Image.file(_image!, fit: BoxFit.cover,
                            width: double.infinity, height: double.infinity),
                        ),
                        Positioned(
                          top: 8, right: 8,
                          child: GestureDetector(
                            onTap: () => setState(() => _image = null),
                            child: Container(
                              padding: const EdgeInsets.all(6),
                              decoration: BoxDecoration(
                                color: Colors.black.withOpacity(.7),
                                shape: BoxShape.circle,
                              ),
                              child: const Icon(Icons.close, color: Colors.white, size: 16),
                            ),
                          ),
                        ),
                        Positioned(
                          bottom: 8, right: 8,
                          child: GestureDetector(
                            onTap: _showImageSourceSheet,
                            child: Container(
                              padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                              decoration: BoxDecoration(
                                color: Colors.black.withOpacity(.7),
                                borderRadius: BorderRadius.circular(8),
                              ),
                              child: const Row(mainAxisSize: MainAxisSize.min, children: [
                                Icon(Icons.edit, color: Colors.white, size: 14),
                                SizedBox(width: 4),
                                Text('Change', style: TextStyle(color: Colors.white, fontSize: 12)),
                              ]),
                            ),
                          ),
                        ),
                      ])
                    : Column(mainAxisAlignment: MainAxisAlignment.center, children: [
                        Container(
                          padding: const EdgeInsets.all(16),
                          decoration: BoxDecoration(
                            color: AppColors.primary.withOpacity(.1),
                            shape: BoxShape.circle,
                          ),
                          child: const Icon(Icons.add_photo_alternate_rounded,
                            color: AppColors.primary, size: 36),
                        ),
                        const SizedBox(height: 12),
                        const Text('Upload Chart Image', style: TextStyle(
                          color: Colors.white, fontWeight: FontWeight.w600, fontSize: 16,
                        )),
                        const SizedBox(height: 6),
                        const Text('Tap to take photo or choose from gallery',
                          style: TextStyle(color: AppColors.textSecondary, fontSize: 13)),
                        const SizedBox(height: 8),
                        const Text('Supports: JPG, PNG, WEBP • Max 10MB',
                          style: TextStyle(color: AppColors.textHint, fontSize: 11)),
                      ]),
              ),
            ),
            const SizedBox(height: 24),

            // Settings
            AppCard(child: Column(children: [
              // Market Type
              Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                const Text('Market Type', style: TextStyle(
                  color: AppColors.textSecondary, fontSize: 13, fontWeight: FontWeight.w500,
                )),
                const SizedBox(height: 10),
                Wrap(spacing: 8, children: ['crypto','forex','stocks','commodities','indices']
                  .map((m) => GestureDetector(
                    onTap: () => setState(() => _marketType = m),
                    child: AnimatedContainer(
                      duration: const Duration(milliseconds: 200),
                      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 8),
                      decoration: BoxDecoration(
                        color: _marketType == m
                            ? marketColor(m).withOpacity(.2)
                            : AppColors.surfaceBg,
                        borderRadius: BorderRadius.circular(10),
                        border: Border.all(
                          color: _marketType == m ? marketColor(m) : AppColors.divider,
                        ),
                      ),
                      child: Text(m.toUpperCase(), style: TextStyle(
                        color: _marketType == m ? marketColor(m) : AppColors.textSecondary,
                        fontSize: 12, fontWeight: FontWeight.w600,
                      )),
                    ),
                  )).toList(),
                ),
              ]),
              const Divider(height: 24),

              // Symbol
              Row(children: [
                Expanded(child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                  const Text('Symbol (optional)', style: TextStyle(
                    color: AppColors.textSecondary, fontSize: 13,
                  )),
                  const SizedBox(height: 8),
                  TextField(
                    controller: _symbolCtrl,
                    style: const TextStyle(color: Colors.white),
                    decoration: const InputDecoration(
                      hintText: 'BTC/USDT',
                      isDense: true,
                      contentPadding: EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                    ),
                  ),
                ])),
                const SizedBox(width: 12),
                Expanded(child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                  const Text('Timeframe', style: TextStyle(
                    color: AppColors.textSecondary, fontSize: 13,
                  )),
                  const SizedBox(height: 8),
                  DropdownButtonFormField<String>(
                    value: _timeframe,
                    dropdownColor: AppColors.surfaceBg,
                    style: const TextStyle(color: Colors.white),
                    hint: const Text('Select', style: TextStyle(color: AppColors.textHint)),
                    decoration: const InputDecoration(
                      isDense: true,
                      contentPadding: EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                    ),
                    items: ['1m','5m','15m','30m','1h','4h','1d','1w']
                        .map((tf) => DropdownMenuItem(value: tf, child: Text(tf)))
                        .toList(),
                    onChanged: (v) => setState(() => _timeframe = v),
                  ),
                ])),
              ]),
              const Divider(height: 24),

              // Trade Type
              Row(mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [
                const Text('Trade Type', style: TextStyle(
                  color: AppColors.textSecondary, fontSize: 13,
                )),
                Row(children: ['spot','futures'].map((t) => Padding(
                  padding: const EdgeInsets.only(left: 8),
                  child: GestureDetector(
                    onTap: () => setState(() => _tradeType = t),
                    child: Container(
                      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 6),
                      decoration: BoxDecoration(
                        color: _tradeType == t ? AppColors.primary.withOpacity(.2) : AppColors.surfaceBg,
                        borderRadius: BorderRadius.circular(8),
                        border: Border.all(
                          color: _tradeType == t ? AppColors.primary : AppColors.divider,
                        ),
                      ),
                      child: Text(t.toUpperCase(), style: TextStyle(
                        color: _tradeType == t ? AppColors.primary : AppColors.textSecondary,
                        fontSize: 12, fontWeight: FontWeight.w600,
                      )),
                    ),
                  ),
                )).toList()),
              ]),
            ])),
            const SizedBox(height: 24),

            // AI Analysis info card
            AppCard(
              color: AppColors.primary.withOpacity(.08),
              child: Row(children: [
                Container(
                  padding: const EdgeInsets.all(10),
                  decoration: BoxDecoration(
                    color: AppColors.primary.withOpacity(.15),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: const Icon(Icons.psychology, color: AppColors.primary, size: 24),
                ),
                const SizedBox(width: 12),
                const Expanded(child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                  Text('AI-Powered Analysis', style: TextStyle(
                    color: Colors.white, fontWeight: FontWeight.w600,
                  )),
                  SizedBox(height: 3),
                  Text('GPT-4o Vision analyzes patterns, indicators, support/resistance, and generates signals.',
                    style: TextStyle(color: AppColors.textSecondary, fontSize: 12, height: 1.4)),
                ])),
              ]),
            ),
            const SizedBox(height: 28),

            // Analyze Button
            AppButton(
              label: ap.uploading ? 'Analyzing...' : 'Analyze with AI',
              width: double.infinity,
              loading: ap.uploading,
              icon: Icons.auto_awesome,
              onPressed: ap.uploading ? null : _analyze,
            ),
            const SizedBox(height: 80),
          ]),
        ),
      ),
    );
  }

  void _showImageSourceSheet() {
    showModalBottomSheet(
      context: context,
      backgroundColor: AppColors.cardBg,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (_) => SafeArea(
        child: Padding(
          padding: const EdgeInsets.all(20),
          child: Column(mainAxisSize: MainAxisSize.min, children: [
            const Text('Select Image Source', style: TextStyle(
              color: Colors.white, fontSize: 16, fontWeight: FontWeight.w600,
            )),
            const SizedBox(height: 20),
            Row(children: [
              Expanded(child: _sourceOption(
                icon: Icons.camera_alt_rounded,
                label: 'Camera',
                color: AppColors.primary,
                onTap: () { Navigator.pop(context); _pickImage(ImageSource.camera); },
              )),
              const SizedBox(width: 12),
              Expanded(child: _sourceOption(
                icon: Icons.photo_library_rounded,
                label: 'Gallery',
                color: AppColors.secondary,
                onTap: () { Navigator.pop(context); _pickImage(ImageSource.gallery); },
              )),
            ]),
          ]),
        ),
      ),
    );
  }

  Widget _sourceOption({
    required IconData icon,
    required String label,
    required Color color,
    required VoidCallback onTap,
  }) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.symmetric(vertical: 20),
        decoration: BoxDecoration(
          color: color.withOpacity(.1),
          borderRadius: BorderRadius.circular(14),
          border: Border.all(color: color.withOpacity(.3)),
        ),
        child: Column(children: [
          Icon(icon, color: color, size: 32),
          const SizedBox(height: 8),
          Text(label, style: TextStyle(color: color, fontWeight: FontWeight.w600)),
        ]),
      ),
    );
  }
}
