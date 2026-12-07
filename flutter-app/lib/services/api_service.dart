import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../models/servis_model.dart';

/// API + offline cache (Android / macOS / Windows / iOS)
class ApiService {
  static const String baseUrl = 'http://192.168.1.8/servis-komputer-laravel/public';

  static const _kStats = 'offline_stats_v1';
  static const _kServis = 'offline_servis_v1';
  static const _kInventory = 'offline_inventory_v1';
  static const _kLaporan = 'offline_laporan_v1';

  static Map<String, String> get _headers => {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      };

  static Future<void> _save(String key, Object data) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString(key, jsonEncode(data));
    } catch (_) {}
  }

  static Future<dynamic> _load(String key) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final raw = prefs.getString(key);
      if (raw == null || raw.isEmpty) return null;
      return jsonDecode(raw);
    } catch (_) {
      return null;
    }
  }

  static Future<Map<String, dynamic>?> loginEmail(String email, String password) async {
    try {
      final res = await http
          .post(
            Uri.parse('$baseUrl/api/login.php'),
            headers: _headers,
            body: jsonEncode({'email': email, 'password': password}),
          )
          .timeout(const Duration(seconds: 12));
      if (res.statusCode == 200) {
        final data = jsonDecode(res.body);
        if (data['success'] == true) return data['user'];
      }
    } catch (_) {}
    return null;
  }

  static Future<Map<String, dynamic>?> loginGoogle({
    required String email,
    required String name,
    String? googleId,
    String? photo,
  }) async {
    try {
      final res = await http
          .post(
            Uri.parse('$baseUrl/api/google-login.php'),
            headers: _headers,
            body: jsonEncode({
              'email': email,
              'name': name,
              'google_id': googleId,
              'photo': photo,
            }),
          )
          .timeout(const Duration(seconds: 12));
      if (res.statusCode == 200) {
        final data = jsonDecode(res.body);
        if (data['success'] == true) return data['user'];
      }
    } catch (_) {}
    return null;
  }

  static Future<Map<String, dynamic>?> loginFacebook({
    required String id,
    required String email,
    required String name,
    String? photo,
  }) async {
    try {
      final res = await http
          .post(
            Uri.parse('$baseUrl/api/facebook-login.php'),
            headers: _headers,
            body: jsonEncode({
              'id': id,
              'email': email,
              'name': name,
              'photo': photo,
            }),
          )
          .timeout(const Duration(seconds: 12));
      if (res.statusCode == 200) {
        final data = jsonDecode(res.body);
        if (data['success'] == true) return data['user'];
      }
    } catch (_) {}
    return null;
  }

  static Future<StatsModel> getStats() async {
    try {
      final res = await http
          .get(Uri.parse('$baseUrl/api/stats.php'))
          .timeout(const Duration(seconds: 10));
      if (res.statusCode == 200) {
        final data = jsonDecode(res.body);
        if (data['success'] == true) {
          await _save(_kStats, data['data']);
          return StatsModel.fromJson(data['data']);
        }
      }
    } catch (_) {}
    final cached = await _load(_kStats);
    if (cached is Map<String, dynamic>) {
      return StatsModel.fromJson(cached);
    }
    return StatsModel();
  }

  static Future<List<ServisModel>> getServis({String? status, String? q}) async {
    try {
      final params = <String, String>{};
      if (status != null && status.isNotEmpty) params['status'] = status;
      if (q != null && q.isNotEmpty) params['q'] = q;
      final uri = Uri.parse('$baseUrl/api/servis.php').replace(
        queryParameters: params.isEmpty ? null : params,
      );
      final res = await http.get(uri).timeout(const Duration(seconds: 12));
      if (res.statusCode == 200) {
        final data = jsonDecode(res.body);
        if (data['success'] == true) {
          final list = data['data'] as List;
          // only cache full list without filter
          if (params.isEmpty) await _save(_kServis, list);
          return list.map((e) => ServisModel.fromJson(e)).toList();
        }
      }
    } catch (_) {}
    final cached = await _load(_kServis);
    if (cached is List) {
      var list = cached.map((e) => ServisModel.fromJson(Map<String, dynamic>.from(e as Map))).toList();
      if (status != null && status.isNotEmpty) {
        list = list.where((s) => s.status == status).toList();
      }
      return list;
    }
    return [];
  }

  static Future<Map<String, dynamic>?> createServis(Map<String, dynamic> body) async {
    try {
      final res = await http
          .post(
            Uri.parse('$baseUrl/api/servis.php'),
            headers: _headers,
            body: jsonEncode(body),
          )
          .timeout(const Duration(seconds: 12));
      if (res.statusCode == 200) return jsonDecode(res.body);
    } catch (_) {}
    return null;
  }

  static Future<Map<String, dynamic>?> getServisDetail({int? id, String? kode}) async {
    try {
      final params = <String, String>{};
      if (id != null) params['id'] = '$id';
      if (kode != null) params['kode'] = kode;
      final uri = Uri.parse('$baseUrl/api/servis-detail.php').replace(queryParameters: params);
      final res = await http.get(uri).timeout(const Duration(seconds: 10));
      if (res.statusCode == 200) return jsonDecode(res.body);
    } catch (_) {}
    return null;
  }

  static Future<bool> updateStatus({
    required int id,
    required String status,
    String? catatan,
    double? biaya,
  }) async {
    try {
      final body = <String, dynamic>{'id': id, 'status': status};
      if (catatan != null) body['catatan'] = catatan;
      if (biaya != null) body['biaya'] = biaya;
      final res = await http
          .post(
            Uri.parse('$baseUrl/api/servis-detail.php'),
            headers: _headers,
            body: jsonEncode(body),
          )
          .timeout(const Duration(seconds: 10));
      if (res.statusCode == 200) {
        final data = jsonDecode(res.body);
        return data['success'] == true;
      }
    } catch (_) {}
    return false;
  }

  static Future<List<SparepartModel>> getInventory({String? q}) async {
    try {
      final uri = Uri.parse('$baseUrl/api/inventory.php').replace(
        queryParameters: q != null && q.isNotEmpty ? {'q': q} : null,
      );
      final res = await http.get(uri).timeout(const Duration(seconds: 10));
      if (res.statusCode == 200) {
        final data = jsonDecode(res.body);
        if (data['success'] == true) {
          final list = data['data'] as List;
          if (q == null || q.isEmpty) await _save(_kInventory, list);
          return list.map((e) => SparepartModel.fromJson(e)).toList();
        }
      }
    } catch (_) {}
    final cached = await _load(_kInventory);
    if (cached is List) {
      return cached.map((e) => SparepartModel.fromJson(Map<String, dynamic>.from(e as Map))).toList();
    }
    return [];
  }

  static Future<Map<String, dynamic>?> getLaporan() async {
    try {
      final res = await http
          .get(Uri.parse('$baseUrl/api/laporan.php'))
          .timeout(const Duration(seconds: 10));
      if (res.statusCode == 200) {
        final data = jsonDecode(res.body);
        if (data['success'] == true) {
          await _save(_kLaporan, data['data']);
          return data['data'];
        }
      }
    } catch (_) {}
    final cached = await _load(_kLaporan);
    if (cached is Map<String, dynamic>) return cached;
    return null;
  }
}
