import 'package:dio/dio.dart';
import 'package:flutter/material.dart';
import '../core/network/api_client.dart';
import '../models/signal_model.dart';

class SignalProvider extends ChangeNotifier {
  final _api = ApiClient.instance.dio;

  List<SignalModel> _signals = [];
  SignalModel? _selectedSignal;
  bool   _loading  = false;
  String? _error;
  String _selectedMarket = 'all';
  String _selectedType   = 'all';

  List<SignalModel> get signals        => _signals;
  SignalModel?      get selectedSignal => _selectedSignal;
  bool              get loading        => _loading;
  String?           get error          => _error;
  String get selectedMarket            => _selectedMarket;

  List<SignalModel> get filteredSignals {
    return _signals.where((s) {
      final marketOk = _selectedMarket == 'all' || s.marketType == _selectedMarket;
      final typeOk   = _selectedType   == 'all' || s.signalType == _selectedType;
      return marketOk && typeOk;
    }).toList();
  }

  Future<void> fetchSignals({String? marketType, String? status}) async {
    _setLoading(true);
    try {
      final resp = await _api.get('/signals', queryParameters: {
        if (marketType != null) 'market_type': marketType,
        'status': status ?? 'active',
        'per_page': 50,
      });
      _signals = (resp.data['data'] as List)
          .map((e) => SignalModel.fromJson(e))
          .toList();
      _error = null;
    } on DioException catch (e) {
      _error = ApiException.fromDio(e).message;
    } finally {
      _setLoading(false);
    }
  }

  Future<SignalModel?> getSignal(int id) async {
    try {
      final resp = await _api.get('/signals/$id');
      final signal = SignalModel.fromJson(resp.data['data']);
      _selectedSignal = signal;
      notifyListeners();
      return signal;
    } on DioException catch (e) {
      _error = ApiException.fromDio(e).message;
      notifyListeners();
      return null;
    }
  }

  void setMarketFilter(String market) {
    _selectedMarket = market;
    notifyListeners();
  }

  void setTypeFilter(String type) {
    _selectedType = type;
    notifyListeners();
  }

  void _setLoading(bool v) {
    _loading = v;
    notifyListeners();
  }
}
