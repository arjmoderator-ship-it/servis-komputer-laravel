import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../services/api_service.dart';

class LaporanScreen extends StatefulWidget {
  const LaporanScreen({super.key});

  @override
  State<LaporanScreen> createState() => _LaporanScreenState();
}

class _LaporanScreenState extends State<LaporanScreen> {
  Map<String, dynamic>? _data;
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    final d = await ApiService.getLaporan();
    if (mounted) setState(() { _data = d; _loading = false; });
  }

  @override
  Widget build(BuildContext context) {
    final currency = NumberFormat.currency(locale: 'id_ID', symbol: 'Rp ', decimalDigits: 0);
    return Scaffold(
      appBar: AppBar(
        title: const Text('Laporan'),
        actions: [IconButton(icon: const Icon(Icons.refresh), onPressed: _load)],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _data == null
              ? Center(child: Text('Gagal memuat laporan\nPastikan server 192.168.0.5 aktif', textAlign: TextAlign.center, style: TextStyle(color: Colors.grey.shade600)))
              : RefreshIndicator(
                  onRefresh: _load,
                  child: ListView(
                    padding: const EdgeInsets.all(20),
                    children: [
                      Card(
                        color: Colors.indigo.shade50,
                        child: Padding(
                          padding: const EdgeInsets.all(20),
                          child: Column(
                            children: [
                              const Text('Total Pendapatan', style: TextStyle(color: Colors.indigo)),
                              const SizedBox(height: 8),
                              Text(
                                currency.format(double.tryParse('${_data!['pendapatan']}') ?? 0),
                                style: const TextStyle(fontSize: 28, fontWeight: FontWeight.bold, color: Colors.indigo),
                              ),
                            ],
                          ),
                        ),
                      ),
                      const SizedBox(height: 16),
                      Row(
                        children: [
                          Expanded(child: _mini('Total Servis', '${_data!['total_servis']}', Colors.blue)),
                          const SizedBox(width: 12),
                          Expanded(child: _mini('Selesai', '${_data!['selesai']}', Colors.green)),
                        ],
                      ),
                      const SizedBox(height: 24),
                      const Text('Per Status', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 16)),
                      const SizedBox(height: 8),
                      ...((_data!['by_status'] as List?) ?? []).map((e) {
                        return ListTile(
                          dense: true,
                          title: Text('${e['status']}'),
                          trailing: Text('${e['jumlah']}', style: const TextStyle(fontWeight: FontWeight.bold)),
                        );
                      }),
                      const SizedBox(height: 16),
                      const Text('Top Merek', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 16)),
                      const SizedBox(height: 8),
                      ...((_data!['top_merek'] as List?) ?? []).map((e) {
                        return ListTile(
                          dense: true,
                          leading: const Icon(Icons.devices, size: 20),
                          title: Text('${e['merek']}'),
                          trailing: Text('${e['jumlah']} unit'),
                        );
                      }),
                    ],
                  ),
                ),
    );
  }

  Widget _mini(String label, String value, Color color) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: color.withOpacity(0.1),
        borderRadius: BorderRadius.circular(12),
      ),
      child: Column(
        children: [
          Text(value, style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold, color: color)),
          Text(label, style: TextStyle(fontSize: 12, color: Colors.grey.shade700)),
        ],
      ),
    );
  }
}
