import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../models/gudang_model.dart';
import '../models/user_model.dart';

class ApiService {
  static const String baseUrl = 'http://127.0.0.1:8000/api';

  Future<String?> _getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('token');
  }

  Future<void> _saveToken(String token) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('token', token);
  }

  Future<void> clearToken() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('token');
  }

  Map<String, String> _headers(String? token) => {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        if (token != null) 'Authorization': 'Bearer $token',
      };

  // ---- AUTH ----
  Future<bool> login(String email, String password) async {
    final res = await http.post(
      Uri.parse('$baseUrl/login'),
      headers: _headers(null),
      body: jsonEncode({'email': email, 'password': password}),
    );

    if (res.statusCode == 200) {
      final data = jsonDecode(res.body);
      await _saveToken(data['token']);
      return true;
    }
    return false;
  }

  Future<void> logout() async {
    final token = await _getToken();
    await http.post(Uri.parse('$baseUrl/logout'), headers: _headers(token));
    await clearToken();
  }

  Future<UserModel?> getProfile() async {
    final token = await _getToken();
    final res = await http.get(Uri.parse('$baseUrl/profile'), headers: _headers(token));
    if (res.statusCode == 200) {
      return UserModel.fromJson(jsonDecode(res.body));
    }
    return null;
  }

  // ---- GUDANG ----
  Future<List<Gudang>> getGudangList() async {
    final token = await _getToken();
    final res = await http.get(Uri.parse('$baseUrl/gudang'), headers: _headers(token));
    if (res.statusCode == 200) {
      final List data = jsonDecode(res.body);
      return data.map((e) => Gudang.fromJson(e)).toList();
    }
    throw Exception('Gagal mengambil data gudang');
  }
}
