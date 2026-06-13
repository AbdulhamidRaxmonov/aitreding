import 'package:dio/dio.dart';
import 'package:flutter/material.dart';
import '../core/network/api_client.dart';
import '../models/analysis_model.dart';

class AnalysisProvider extends ChangeNotifier {
  final _api = ApiClient.instance.dio;

  List<AnalysisModel> _analyses = [];
  AnalysisModel? _currentAnalysis;
  bool _loading  = false;
  bool _uploading = false;
  String? _error;

  List<AnalysisModel> get analyses   => _analyses;
  AnalysisModel? get currentAnalysis => _currentAnalysis;
  bool   get loading   => _loading;
  bool   get uploading => _uploading;
  String? get error    => _error;

  Future<void> fetchAnalyses({String? marketType}) async {
    _setLoading(true);
    try {
      final resp = await _api.get('/analyses', queryParameters: {
        if (marketType != null) 'market_type': marketType,
      });
      _analyses = (resp.data['data'] as List)
          .map((e) => AnalysisModel.fromJson(e))
          .toList();
      _error = null;
    } on DioException catch (e) {
      _error = ApiException.fromDio(e).message;
    } finally {
      _setLoading(false);
    }
  }

  Future<AnalysisModel?> analyzeChart({
    required String imagePath,
    required String marketType,
    String? symbol,
    String? timeframe,
    String? tradeType,
  }) async {
    _uploading = true;
    _error = null;
    notifyListeners();

    try {
      final formData = FormData.fromMap({
        'image':       await MultipartFile.fromFile(imagePath, filename: 'chart.jpg'),
        'market_type': marketType,
        if (symbol    != null) 'symbol':     symbol,
        if (timeframe != null) 'timeframe':  timeframe,
        if (tradeType != null) 'trade_type': tradeType,
      });

      final resp = await _api.post('/analyses', data: formData);
      final analysis = AnalysisModel.fromJson(resp.data['data']);
      _currentAnalysis = analysis;
      _analyses.insert(0, analysis);
      return analysis;
    } on DioException catch (e) {
      final ex = ApiException.fromDio(e);
      _error = ex.message;
      if (e.response?.statusCode == 403) {
        _error = 'upgrade_required';
      }
      return null;
    } finally {
      _uploading = false;
      notifyListeners();
    }
  }

  Future<AnalysisModel?> getAnalysis(int id) async {
    try {
      final resp = await _api.get('/analyses/$id');
      final analysis = AnalysisModel.fromJson(resp.data['data']);
      _currentAnalysis = analysis;
      notifyListeners();
      return analysis;
    } on DioException catch (e) {
      _error = ApiException.fromDio(e).message;
      return null;
    }
  }

  Future<bool> deleteAnalysis(int id) async {
    try {
      await _api.delete('/analyses/$id');
      _analyses.removeWhere((a) => a.id == id);
      notifyListeners();
      return true;
    } on DioException catch (e) {
      _error = ApiException.fromDio(e).message;
      return false;
    }
  }

  void setCurrentAnalysis(AnalysisModel? a) {
    _currentAnalysis = a;
    notifyListeners();
  }

  void clearError() {
    _error = null;
    notifyListeners();
  }

  void _setLoading(bool v) {
    _loading = v;
    notifyListeners();
  }
}
