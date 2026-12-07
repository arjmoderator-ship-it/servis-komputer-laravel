import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../services/api_service.dart';
import '../models/servis_model.dart';

class InventoryScreen extends StatefulWidget {
  const InventoryScreen({super.key});

  @override
  State<InventoryScreen> createState() => _InventoryScreenState();
}

class _InventoryScreenState extends State<InventoryScreen> {
  List<SparepartModel> _list = [];
  bool _loading = true;
  final _searchCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    final data = await ApiService.getInventory(q: _searchCtrl.text.trim().isEmpty ? null : _searchCtrl.text.trim());
    if (mounted) setState(() { _list = data; _loading = false; });
  }

  @override
  Widget build(BuildContext context) {
    final currency = NumberFormat.currency(locale: 'id_ID', symbol: 'Rp ', decimalDigits: 0);
    return Scaffold(
      appBar: AppBar(title: const Text('Inventory Sparepart')),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.all(16),
            child: TextField(
              controller: _searchCtrl,
              decoration: InputDecoration(
                hintText: 'Cari sparepart...',
                prefixIcon: const Icon(Icons.search),
                border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
              ),
              onSubmitted: (_) => _load(),
            ),
          ),
          Expanded(
            child: _loading
                ? const Center(child: CircularProgressIndicator())
                : _list.isEmpty
                    ? Center(child: Text('Tidak ada data / server offline', style: TextStyle(color: Colors.grey.shade600)))
                    : RefreshIndicator(
                        onRefresh: _load,
                        child: ListView.builder(
                          padding: const EdgeInsets.fromLTRB(16, 0, 16, 16),
                          itemCount: _list.length,
                          itemBuilder: (_, i) {
                            final p = _list[i];
                            final low = p.stok < 10;
                            return Card(
                              margin: const EdgeInsets.only(bottom: 10),
                              child: ListTile(
                                leading: CircleAvatar(
                                  backgroundColor: low ? Colors.red.withOpacity(0.15) : Colors.teal.withOpacity(0.15),
                                  child: Icon(Icons.inventory_2, color: low ? Colors.red : Colors.teal),
                                ),
                                title: Text(p.nama, style: const TextStyle(fontWeight: FontWeight.w600)),
                                subtitle: Text('${p.kategori ?? "-"} · ${p.supplier ?? "-"}'),
                                trailing: Column(
                                  mainAxisAlignment: MainAxisAlignment.center,
                                  crossAxisAlignment: CrossAxisAlignment.end,
                                  children: [
                                    Text('Stok: ${p.stok}', style: TextStyle(
                                      fontWeight: FontWeight.bold,
                                      color: low ? Colors.red : Colors.green.shade700,
                                    )),
                                    Text(currency.format(p.harga), style: const TextStyle(fontSize: 12)),
                                  ],
                                ),
                              ),
                            );
                          },
                        ),
                      ),
          ),
        ],
      ),
    );
  }
}
