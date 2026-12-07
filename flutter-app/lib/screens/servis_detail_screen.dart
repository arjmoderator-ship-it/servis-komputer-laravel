import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../services/api_service.dart';
import '../models/servis_model.dart';

class ServisDetailScreen extends StatefulWidget {
  final int servisId;
  const ServisDetailScreen({super.key, required this.servisId});

  @override
  State<ServisDetailScreen> createState() => _ServisDetailScreenState();
}

class _ServisDetailScreenState extends State<ServisDetailScreen> {
  ServisModel? _servis;
  bool _loading = true;
  final _statuses = ['Masuk', 'Diagnosa', 'Proses', 'Selesai', 'Diambil', 'Dibatalkan'];

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    final res = await ApiService.getServisDetail(id: widget.servisId);
    if (mounted) {
      if (res != null && res['success'] == true) {
        _servis = ServisModel.fromJson(res['data']);
      }
      setState(() => _loading = false);
    }
  }

  Future<void> _updateStatus(String status) async {
    final ok = await ApiService.updateStatus(id: widget.servisId, status: status);
    if (!mounted) return;
    if (ok) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Status diupdate'), backgroundColor: Colors.green));
      _load();
    } else {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Gagal update status'), backgroundColor: Colors.red));
    }
  }

  @override
  Widget build(BuildContext context) {
    final currency = NumberFormat.currency(locale: 'id_ID', symbol: 'Rp ', decimalDigits: 0);
    return Scaffold(
      appBar: AppBar(title: Text(_servis?.kodeServis ?? 'Detail Servis')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _servis == null
              ? const Center(child: Text('Data tidak ditemukan'))
              : ListView(
                  padding: const EdgeInsets.all(20),
                  children: [
                    _infoCard('Perangkat', _servis!.deviceLabel, Icons.devices),
                    _infoCard('Pelanggan', _servis!.namaPelanggan ?? '-', Icons.person),
                    if (_servis!.noHpPelanggan != null) _infoCard('No. HP', _servis!.noHpPelanggan!, Icons.phone),
                    _infoCard('Keluhan', _servis!.keluhan, Icons.report_problem),
                    _infoCard('Status', _servis!.status, Icons.info),
                    _infoCard('Biaya', currency.format(_servis!.biaya), Icons.payments),
                    if (_servis!.tanggalMasuk != null) _infoCard('Tanggal Masuk', _servis!.tanggalMasuk!, Icons.calendar_today),
                    if (_servis!.catatan != null && _servis!.catatan!.isNotEmpty)
                      _infoCard('Catatan', _servis!.catatan!, Icons.note),
                    const SizedBox(height: 20),
                    const Text('Update Status', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 16)),
                    const SizedBox(height: 12),
                    Wrap(
                      spacing: 8,
                      runSpacing: 8,
                      children: _statuses.map((s) {
                        final selected = _servis!.status == s;
                        return ChoiceChip(
                          label: Text(s),
                          selected: selected,
                          onSelected: selected ? null : (_) => _updateStatus(s),
                        );
                      }).toList(),
                    ),
                  ],
                ),
    );
  }

  Widget _infoCard(String label, String value, IconData icon) {
    return Card(
      margin: const EdgeInsets.only(bottom: 10),
      child: ListTile(
        leading: Icon(icon, color: Colors.blue),
        title: Text(label, style: TextStyle(fontSize: 12, color: Colors.grey.shade600)),
        subtitle: Text(value, style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w500, color: Colors.black87)),
      ),
    );
  }
}
