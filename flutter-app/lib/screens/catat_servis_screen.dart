import 'package:flutter/material.dart';
import '../services/api_service.dart';

class CatatServisScreen extends StatefulWidget {
  const CatatServisScreen({super.key});

  @override
  State<CatatServisScreen> createState() => _CatatServisScreenState();
}

class _CatatServisScreenState extends State<CatatServisScreen> {
  final _formKey = GlobalKey<FormState>();
  final _namaCtrl = TextEditingController();
  final _hpCtrl = TextEditingController();
  final _merekCtrl = TextEditingController();
  final _modelCtrl = TextEditingController();
  final _keluhanCtrl = TextEditingController();
  final _biayaCtrl = TextEditingController();
  String _jenis = 'Laptop';
  bool _loading = false;

  final _jenisList = ['Laptop', 'PC Desktop', 'Printer', 'Monitor', 'Lainnya'];

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;
    setState(() => _loading = true);
    final res = await ApiService.createServis({
      'nama_pelanggan': _namaCtrl.text.trim(),
      'no_hp': _hpCtrl.text.trim(),
      'jenis_perangkat': _jenis,
      'merek': _merekCtrl.text.trim(),
      'model': _modelCtrl.text.trim(),
      'keluhan': _keluhanCtrl.text.trim(),
      'biaya': double.tryParse(_biayaCtrl.text) ?? 0,
    });
    setState(() => _loading = false);
    if (!mounted) return;
    if (res != null && res['success'] == true) {
      final kode = res['data']?['kode_servis'] ?? '';
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Berhasil dicatat! Kode: $kode'), backgroundColor: Colors.green),
      );
      Navigator.pop(context, true);
    } else {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(res?['message'] ?? 'Gagal menyimpan. Cek koneksi ke 192.168.0.5'), backgroundColor: Colors.red),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Catat Servis Baru')),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(20),
          children: [
            const Text('Data Pelanggan', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 16)),
            const SizedBox(height: 12),
            TextFormField(
              controller: _namaCtrl,
              decoration: const InputDecoration(labelText: 'Nama Pelanggan *', prefixIcon: Icon(Icons.person)),
              validator: (v) => (v == null || v.trim().isEmpty) ? 'Wajib diisi' : null,
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _hpCtrl,
              keyboardType: TextInputType.phone,
              decoration: const InputDecoration(labelText: 'No. HP', prefixIcon: Icon(Icons.phone)),
            ),
            const SizedBox(height: 24),
            const Text('Data Perangkat', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 16)),
            const SizedBox(height: 12),
            DropdownButtonFormField<String>(
              value: _jenis,
              decoration: const InputDecoration(labelText: 'Jenis Perangkat', prefixIcon: Icon(Icons.devices)),
              items: _jenisList.map((e) => DropdownMenuItem(value: e, child: Text(e))).toList(),
              onChanged: (v) => setState(() => _jenis = v ?? 'Laptop'),
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _merekCtrl,
              decoration: const InputDecoration(labelText: 'Merek', prefixIcon: Icon(Icons.branding_watermark)),
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _modelCtrl,
              decoration: const InputDecoration(labelText: 'Model', prefixIcon: Icon(Icons.laptop)),
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _keluhanCtrl,
              maxLines: 3,
              decoration: const InputDecoration(labelText: 'Keluhan *', prefixIcon: Icon(Icons.report_problem), alignLabelWithHint: true),
              validator: (v) => (v == null || v.trim().isEmpty) ? 'Wajib diisi' : null,
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _biayaCtrl,
              keyboardType: TextInputType.number,
              decoration: const InputDecoration(labelText: 'Estimasi Biaya (Rp)', prefixIcon: Icon(Icons.payments)),
            ),
            const SizedBox(height: 28),
            SizedBox(
              height: 52,
              child: ElevatedButton(
                onPressed: _loading ? null : _submit,
                child: _loading
                    ? const SizedBox(width: 24, height: 24, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                    : const Text('Simpan Servis', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600)),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
