import 'package:dio/dio.dart';
import 'package:flutter/material.dart';
import '../core/network/api_client.dart';
import '../models/plan_model.dart';

class SubscriptionProvider extends ChangeNotifier {
  final _api = ApiClient.instance.dio;

  List<PlanModel> _plans = [];
  bool   _loading = false;
  String? _error;

  List<PlanModel> get plans   => _plans;
  bool            get loading => _loading;
  String?         get error   => _error;

  Future<void> fetchPlans() async {
    _setLoading(true);
    try {
      final resp = await _api.get('/plans');
      _plans = (resp.data['data'] as List)
          .map((e) => PlanModel.fromJson(e))
          .toList();
      _error = null;
    } on DioException catch (e) {
      _error = ApiException.fromDio(e).message;
    } finally {
      _setLoading(false);
    }
  }

  Future<bool> subscribe({
    required int planId,
    required String paymentMethod,
    String? paymentId,
    double? amountPaid,
  }) async {
    _setLoading(true);
    try {
      await _api.post('/subscriptions', data: {
        'plan_id':        planId,
        'payment_method': paymentMethod,
        if (paymentId   != null) 'payment_id':   paymentId,
        if (amountPaid  != null) 'amount_paid':  amountPaid,
      });
      _error = null;
      return true;
    } on DioException catch (e) {
      _error = ApiException.fromDio(e).message;
      return false;
    } finally {
      _setLoading(false);
    }
  }

  Future<bool> verifyReceipt({
    required String platform,
    required String productId,
    required String purchaseToken,
    required String planSlug,
  }) async {
    _setLoading(true);
    try {
      await _api.post('/subscriptions/verify-receipt', data: {
        'platform':       platform,
        'product_id':     productId,
        'purchase_token': purchaseToken,
        'plan_slug':      planSlug,
      });
      return true;
    } on DioException catch (e) {
      _error = ApiException.fromDio(e).message;
      return false;
    } finally {
      _setLoading(false);
    }
  }

  void _setLoading(bool v) {
    _loading = v;
    notifyListeners();
  }
}
