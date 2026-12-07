import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../models/servis_model.dart';
import 'catat_servis_screen.dart';
import 'servis_detail_screen.dart';

class ServisListScreen extends StatefulWidget {
  final bool standalone;
  const ServisListScreen({super.key, this.standalone = false});

  @override
  State<ServisListScreen> createState() => _ServisListScreenState();
}

class _ServisListScreenState extends State<ServisListScreen> {
  List<ServisModel> _list = [];
  bool _loading = true;
  String _filter = 'all';
  final _searchCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    final data = await ApiService.getServis(
      status: _filter == 'all' ? null : _filter,
      q: _searchCtrl.text.trim().isEmpty ? null : _searchCtrl.text.trim(),
    );
    if (mounted) setState(() { _list = data; _loading = false; });
  }

  Color _statusColor(String s) {
    switch (s) {
      case 'Selesai':
      case 'Diambil':
        return Colors.green;
      case 'Proses':
      case 'Diagnosa':
        return Colors.orange;
      case 'Dibatalkan':
        return Colors.grey;
      default:
        return Colors.red;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Daftar Servis'),
        automaticallyImplyLeading: widget.standalone,
      ),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () async {
          await Navigator.push(context, MaterialPageRoute(builder: (_) => const CatatServisScreen()));
          _load();
        },
        icon: const Icon(Icons.add),
        label: const Text('Catat Baru'),
      ),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.fromLTRB(16, 12, 16, 0),
            child: TextField(
              controller: _searchCtrl,
              decoration: InputDecoration(
                hintText: 'Cari kode, merek, pelanggan...',
                prefixIcon: const Icon(Icons.search),
                suffixIcon: IconButton(icon: const Icon(Icons.clear), onPressed: () { _searchCtrl.clear(); _load(); }),
                border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
              ),
              onSubmitted: (_) => _load(),
            ),
          ),
          SingleChildScrollView(
            scrollDirection: Axis.horizontal,
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
            child: Row(
              children: ['all', 'Masuk', 'Diagnosa', 'Proses', 'Selesai', 'Diambil'].map((s) {
                final selected = _filter == s;
                return Padding(
                  padding: const EdgeInsets.only(right: 8),
                  child: FilterChip(
                    label: Text(s == 'all' ? 'Semua' : s),
                    selected: selected,
                    onSelected: (_) {
                      setState(() => _filter = s);
                      _load();
                    },
                  ),
                );
              }).toList(),
            ),
          ),
          Expanded(
            child: _loading
                ? const Center(child: CircularProgressIndicator())
                : _list.isEmpty
                    ? Center(
                        child: Column(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            Icon(Icons.inbox, size: 64, color: Colors.grey.shade400),
                            const SizedBox(height: 12),
                            Text('Belum ada data servis', style: TextStyle(color: Colors.grey.shade600)),
                            const SizedBox(height: 8),
                            Text('Pastikan XAMPP jalan & HP satu WiFi', style: TextStyle(color: Colors.grey.shade500, fontSize: 12)),
                          ],
                        ),
                      )
                    : RefreshIndicator(
                        onRefresh: _load,
                        child: ListView.builder(
                          padding: const EdgeInsets.fromLTRB(16, 0, 16, 80),
                          itemCount: _list.length,
                          itemBuilder: (_, i) {
                            final s = _list[i];
                            final color = _statusColor(s.status);
                            return Card(
                              margin: const EdgeInsets.only(bottom: 10),
                              child: ListTile(
                                leading: CircleAvatar(
                                  backgroundColor: color.withOpacity(0.15),
                                  child: Icon(Icons.devices, color: color),
                                ),
                                title: Text(s.deviceLabel, style: const TextStyle(fontWeight: FontWeight.w600)),
                                subtitle: Text('${s.kodeServis}${s.namaPelanggan != null ? ' · ${s.namaPelanggan}' : ''}'),
                                trailing: Container(
                                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                                  decoration: BoxDecoration(
                                    color: color.withOpacity(0.15),
                                    borderRadius: BorderRadius.circular(20),
                                  ),
                                  child: Text(
                                    s.status,
                                    style: TextStyle(fontSize: 12, color: color, fontWeight: FontWeight.w600),
                                  ),
                                ),
                                onTap: () async {
                                  await Navigator.push(
                                    context,
                                    MaterialPageRoute(builder: (_) => ServisDetailScreen(servisId: s.id)),
                                  );
                                  _load();
                                },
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
