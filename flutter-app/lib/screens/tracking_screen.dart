import 'package:flutter/material.dart';
import '../services/api_service.dart';
import 'servis_detail_screen.dart';

class TrackingScreen extends StatefulWidget {
  const TrackingScreen({super.key});

  @override
  State<TrackingScreen> createState() => _TrackingScreenState();
}

class _TrackingScreenState extends State<TrackingScreen> {
  final _kodeCtrl = TextEditingController();
  bool _loading = false;
  String? _error;

  Future<void> _track() async {
    final kode = _kodeCtrl.text.trim();
    if (kode.isEmpty) {
      setState(() => _error = 'Masukkan kode servis');
      return;
    }
    setState(() { _loading = true; _error = null; });
    final res = await ApiService.getServisDetail(kode: kode);
    setState(() => _loading = false);
    if (!mounted) return;
    if (res != null && res['success'] == true && res['data'] != null) {
      final id = int.tryParse('${res['data']['id']}') ?? 0;
      Navigator.push(context, MaterialPageRoute(builder: (_) => ServisDetailScreen(servisId: id)));
    } else {
      setState(() => _error = res?['message'] ?? 'Kode tidak ditemukan. Cek koneksi server.');
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Tracking Servis')),
      body: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Icon(Icons.search, size: 64, color: Colors.purple.shade300),
            const SizedBox(height: 16),
            const Text(
              'Lacak Status Servis',
              textAlign: TextAlign.center,
              style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 8),
            Text(
              'Masukkan kode servis (contoh: SRV-2026-001)',
              textAlign: TextAlign.center,
              style: TextStyle(color: Colors.grey.shade600),
            ),
            const SizedBox(height: 28),
            TextField(
              controller: _kodeCtrl,
              textCapitalization: TextCapitalization.characters,
              decoration: const InputDecoration(
                labelText: 'Kode Servis',
                prefixIcon: Icon(Icons.qr_code),
                border: OutlineInputBorder(),
              ),
              onSubmitted: (_) => _track(),
            ),
            if (_error != null) ...[
              const SizedBox(height: 12),
              Text(_error!, style: TextStyle(color: Colors.red.shade700), textAlign: TextAlign.center),
            ],
            const SizedBox(height: 20),
            SizedBox(
              height: 52,
              child: ElevatedButton(
                onPressed: _loading ? null : _track,
                child: _loading
                    ? const SizedBox(width: 24, height: 24, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                    : const Text('Lacak Sekarang', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600)),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
