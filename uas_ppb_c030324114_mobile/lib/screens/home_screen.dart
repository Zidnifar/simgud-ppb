import 'package:flutter/material.dart';
import '../models/gudang_model.dart';
import '../services/api_service.dart';
import '../widgets/app_bottom_nav.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  static const Color navy = Color(0xFF1E3A5F);

  final _apiService = ApiService();
  late Future<List<Gudang>> _future;

  @override
  void initState() {
    super.initState();
    _future = _apiService.getGudangList();
  }

  void _refresh() {
    setState(() => _future = _apiService.getGudangList());
  }

  Color _typeColor(String jenis) {
    switch (jenis.toLowerCase()) {
      case 'dingin':
      case 'cold storage':
        return const Color(0xFF1976D2);
      case 'kering':
        return const Color(0xFF9C6B1E);
      default:
        return navy;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF7F8FA),
      body: SafeArea(
        child: Column(
          children: [
            // Header banner, senada dengan referensi (kartu navy di atas)
            Container(
              width: double.infinity,
              margin: const EdgeInsets.fromLTRB(16, 16, 16, 8),
              padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 18),
              decoration: BoxDecoration(
                color: navy,
                borderRadius: BorderRadius.circular(16),
              ),
              child: Row(
                children: [
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: const [
                        Text(
                          'Daftar Gudang',
                          style: TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.bold),
                        ),
                        SizedBox(height: 4),
                        Text(
                          'Semua gudang yang terdaftar',
                          style: TextStyle(color: Colors.white70, fontSize: 12.5),
                        ),
                      ],
                    ),
                  ),
                  IconButton(
                    onPressed: _refresh,
                    icon: const Icon(Icons.refresh, color: Colors.white),
                  ),
                ],
              ),
            ),
            Expanded(
              child: RefreshIndicator(
                onRefresh: () async => _refresh(),
                child: FutureBuilder<List<Gudang>>(
                  future: _future,
                  builder: (context, snapshot) {
                    if (snapshot.connectionState == ConnectionState.waiting) {
                      return const Center(child: CircularProgressIndicator());
                    }
                    if (snapshot.hasError) {
                      return Center(child: Text('Gagal memuat data: ${snapshot.error}'));
                    }
                    final data = snapshot.data ?? [];
                    if (data.isEmpty) {
                      return const Center(child: Text('Belum ada data gudang.'));
                    }
                    return ListView.separated(
                      padding: const EdgeInsets.fromLTRB(16, 8, 16, 16),
                      itemCount: data.length,
                      separatorBuilder: (_, __) => const SizedBox(height: 12),
                      itemBuilder: (context, i) {
                        final g = data[i];
                        final typeColor = _typeColor(g.jenisGudang);
                        return Container(
                          padding: const EdgeInsets.all(16),
                          decoration: BoxDecoration(
                            color: Colors.white,
                            borderRadius: BorderRadius.circular(14),
                            boxShadow: [
                              BoxShadow(
                                color: Colors.black.withOpacity(0.04),
                                blurRadius: 8,
                                offset: const Offset(0, 2),
                              ),
                            ],
                          ),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Row(
                                children: [
                                  Expanded(
                                    child: Text(
                                      g.namaGudang,
                                      style: const TextStyle(fontSize: 15.5, fontWeight: FontWeight.bold),
                                    ),
                                  ),
                                  Container(
                                    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                                    decoration: BoxDecoration(
                                      color: typeColor.withOpacity(0.1),
                                      borderRadius: BorderRadius.circular(20),
                                    ),
                                    child: Text(
                                      g.jenisGudang,
                                      style: TextStyle(color: typeColor, fontSize: 11.5, fontWeight: FontWeight.w600),
                                    ),
                                  ),
                                ],
                              ),
                              const SizedBox(height: 10),
                              Row(
                                children: [
                                  Icon(Icons.straighten, size: 15, color: Colors.grey.shade500),
                                  const SizedBox(width: 6),
                                  Text('Luas: ${g.luas} m²', style: TextStyle(fontSize: 12.5, color: Colors.grey.shade700)),
                                  const SizedBox(width: 16),
                                  Icon(Icons.view_in_ar_outlined, size: 15, color: Colors.grey.shade500),
                                  const SizedBox(width: 6),
                                  Text('Volume: ${g.volume} m³', style: TextStyle(fontSize: 12.5, color: Colors.grey.shade700)),
                                ],
                              ),
                              if (g.keterangan != null && g.keterangan!.trim().isNotEmpty) ...[
                                const SizedBox(height: 8),
                                Text(
                                  g.keterangan!,
                                  style: TextStyle(fontSize: 12.5, color: Colors.grey.shade600),
                                ),
                              ],
                            ],
                          ),
                        );
                      },
                    );
                  },
                ),
              ),
            ),
          ],
        ),
      ),
      bottomNavigationBar: const AppBottomNav(currentIndex: 0),
    );
  }
}
