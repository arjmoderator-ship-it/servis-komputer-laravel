import 'package:flutter/foundation.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:google_sign_in/google_sign_in.dart';
import 'package:flutter_facebook_auth/flutter_facebook_auth.dart';
import 'api_service.dart';

class AuthService extends ChangeNotifier {
  bool _isLoggedIn = false;
  String? _nama;
  String? _email;
  String? _role;
  int? _userId;
  String? _foto;
  String? _loginMethod;

  bool get isLoggedIn => _isLoggedIn;
  String? get nama => _nama;
  String? get email => _email;
  String? get role => _role;
  int? get userId => _userId;
  String? get foto => _foto;
  String? get loginMethod => _loginMethod;

  static const String googleServerClientId =
      '989609650884-48np8sqo3123kn8f7t26p6dsof1jenrr.apps.googleusercontent.com';

  final GoogleSignIn _googleSignIn = GoogleSignIn(
    scopes: ['email', 'profile'],
    serverClientId: googleServerClientId,
  );

  Future<void> loadSession() async {
    final prefs = await SharedPreferences.getInstance();
    _isLoggedIn = prefs.getBool('isLoggedIn') ?? false;
    _nama = prefs.getString('nama');
    _email = prefs.getString('email');
    _role = prefs.getString('role');
    _userId = prefs.getInt('userId');
    _foto = prefs.getString('foto');
    _loginMethod = prefs.getString('loginMethod');
    notifyListeners();
  }

  Future<void> _saveUser(Map<String, dynamic> user) async {
    _isLoggedIn = true;
    _nama = user['nama']?.toString();
    _email = user['email']?.toString();
    _role = user['role']?.toString() ?? 'pelanggan';
    _userId = int.tryParse('${user['id']}');
    _foto = user['foto']?.toString();
    _loginMethod = user['login_method']?.toString() ?? 'email';

    final prefs = await SharedPreferences.getInstance();
    await prefs.setBool('isLoggedIn', true);
    await prefs.setString('nama', _nama ?? '');
    await prefs.setString('email', _email ?? '');
    await prefs.setString('role', _role ?? 'pelanggan');
    if (_userId != null) await prefs.setInt('userId', _userId!);
    if (_foto != null) await prefs.setString('foto', _foto!);
    await prefs.setString('loginMethod', _loginMethod ?? 'email');
    notifyListeners();
  }

  Future<String?> login(String email, String password) async {
    final user = await ApiService.loginEmail(email, password);
    if (user != null) {
      await _saveUser(user);
      return null;
    }
    return 'Login gagal. Cek email/password atau pastikan HP & PC satu WiFi (IP 192.168.0.5).';
  }

  Future<String?> loginWithGoogle() async {
    try {
      final account = await _googleSignIn.signIn();
      if (account == null) return 'Login Google dibatalkan';

      final user = await ApiService.loginGoogle(
        email: account.email,
        name: account.displayName ?? account.email,
        googleId: account.id,
        photo: account.photoUrl,
      );
      if (user != null) {
        await _saveUser(user);
        return null;
      }
      await _saveUser({
        'id': 0,
        'nama': account.displayName ?? account.email.split('@').first,
        'email': account.email,
        'role': 'pelanggan',
        'foto': account.photoUrl ?? 'default.jpg',
        'login_method': 'google',
      });
      return null;
    } catch (e) {
      return 'Google Sign-In error: $e';
    }
  }

  Future<String?> loginWithFacebook() async {
    try {
      final result = await FacebookAuth.instance.login(
        permissions: ['email', 'public_profile'],
      );
      if (result.status != LoginStatus.success) {
        return result.message ?? 'Login Facebook dibatalkan';
      }

      final fbData = await FacebookAuth.instance.getUserData(
        fields: 'id,name,email,picture.width(200)',
      );
      final email = fbData['email']?.toString();
      if (email == null || email.isEmpty) {
        return 'Email Facebook tidak tersedia. Izinkan akses email.';
      }

      String? photo;
      if (fbData['picture'] is Map) {
        photo = fbData['picture']['data']?['url']?.toString();
      }

      final user = await ApiService.loginFacebook(
        id: fbData['id'].toString(),
        email: email,
        name: fbData['name']?.toString() ?? 'Facebook User',
        photo: photo,
      );
      if (user != null) {
        await _saveUser(user);
        return null;
      }
      await _saveUser({
        'id': 0,
        'nama': fbData['name'] ?? email.split('@').first,
        'email': email,
        'role': 'pelanggan',
        'foto': photo ?? 'default.jpg',
        'login_method': 'facebook',
      });
      return null;
    } catch (e) {
      return 'Facebook Login error: $e';
    }
  }

  Future<void> logout() async {
    try { await _googleSignIn.signOut(); } catch (_) {}
    try { await FacebookAuth.instance.logOut(); } catch (_) {}

    _isLoggedIn = false;
    _nama = null;
    _email = null;
    _role = null;
    _userId = null;
    _foto = null;
    _loginMethod = null;
    final prefs = await SharedPreferences.getInstance();
    await prefs.clear();
    notifyListeners();
  }

  Future<void> updateProfile(String nama, String email) async {
    _nama = nama;
    _email = email;
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('nama', nama);
    await prefs.setString('email', email);
    notifyListeners();
  }
}
