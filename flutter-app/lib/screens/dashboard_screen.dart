import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:intl/intl.dart';
import '../services/auth_service.dart';
import '../services/api_service.dart';
import '../models/servis_model.dart';
import 'catat_servis_screen.dart';
import 'tracking_screen.dart';
import 'inventory_screen.dart';
import 'laporan_screen.dart';
import 'servis_list_screen.dart';

class DashboardScreen extends StatefulWidget {
  const DashboardScreen({super.key});

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  StatsModel _stats = StatsModel();
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    final s = await ApiService.getStats();
    if (mounted) setState(() { _stats = s; _loading = false; });
  }

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<AuthService>();
    final currency = NumberFormat.currency(locale: 'id_ID', symbol: 'Rp ', decimalDigits: 0);

    return Scaffold(
      appBar: AppBar(
        title: const Text('ServisPro'),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: _load,
          ),
        ],
      ),
      body: RefreshIndicator(
        onRefresh: _load,
        child: SingleChildScrollView(
          physics: const AlwaysScrollableScrollPhysics(),
          padding: const EdgeInsets.all(20),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                'Halo, ${auth.nama ?? "User"} 👋',
                style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 4),
              Text('Selamat datang di ServisPro', style: TextStyle(color: Colors.grey.shade600)),
              const SizedBox(height: 24),
              if (_loading)
                const Center(child: Padding(
                  padding: EdgeInsets.all(24),
                  child: CircularProgressIndicator(),
                ))
              else ...[
                Row(
                  children: [
                    _StatCard(title: 'Total Servis', value: '${_stats.total}', icon: Icons.build, color: Colors.blue),
                    const SizedBox(width: 12),
                    _StatCard(title: 'Selesai', value: '${_stats.selesai}', icon: Icons.check_circle, color: Colors.green),
                  ],
                ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    _StatCard(title: 'Proses', value: '${_stats.proses}', icon: Icons.hourglass_top, color: Colors.orange),
                    const SizedBox(width: 12),
                    _StatCard(title: 'Pending', value: '${_stats.pending}', icon: Icons.pending, color: Colors.red),
                  ],
                ),
                const SizedBox(height: 12),
                Card(
                  child: ListTile(
                    leading: CircleAvatar(
                      backgroundColor: Colors.teal.withOpacity(0.15),
                      child: const Icon(Icons.payments, color: Colors.teal),
                    ),
                    title: const Text('Pendapatan'),
                    subtitle: Text(currency.format(_stats.pendapatan), style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                  ),
                ),
              ],
              const SizedBox(height: 28),
              const Text('Denah Fitur Toko', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w700)),
              const SizedBox(height: 4),
              Text('Ketuk ruangan untuk membuka fitur', style: TextStyle(color: Colors.grey.shade600, fontSize: 13)),
              const SizedBox(height: 14),
              GridView.count(
                crossAxisCount: MediaQuery.of(context).size.width > 700 ? 4 : 2,
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                mainAxisSpacing: 12,
                crossAxisSpacing: 12,
                childAspectRatio: 1.15,
                children: [
                  _RoomTile(icon: Icons.add_circle_outline, label: 'Catat Servis', tools: 'Form · Perangkat · Kode', color: const Color(0xFF1A56DB),
                    onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const CatatServisScreen()))),
                  _RoomTile(icon: Icons.list_alt, label: 'Daftar Servis', tools: 'Antrian · Filter · Detail', color: const Color(0xFF0EA5E9),
                    onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const ServisListScreen(standalone: true)))),
                  _RoomTile(icon: Icons.track_changes, label: 'Tracking', tools: 'Status · Riwayat · Kode', color: const Color(0xFF7C3AED),
                    onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const TrackingScreen()))),
                  _RoomTile(icon: Icons.inventory_2_outlined, label: 'Inventory', tools: 'SSD · RAM · Stok', color: const Color(0xFF059669),
                    onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const InventoryScreen()))),
                  _RoomTile(icon: Icons.bar_chart_rounded, label: 'Laporan', tools: 'Pendapatan · Periode', color: const Color(0xFFD97706),
                    onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const LaporanScreen()))),
                  _RoomTile(icon: Icons.people_outline, label: 'Pelanggan', tools: 'Data · Kontak · Cari', color: const Color(0xFF6366F1),
                    onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const ServisListScreen(standalone: true)))),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class _StatCard extends StatelessWidget {
  final String title, value;
  final IconData icon;
  final Color color;
  const _StatCard({required this.title, required this.value, required this.icon, required this.color});

  @override
  Widget build(BuildContext context) {
    return Expanded(
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: color.withOpacity(0.1),
          borderRadius: BorderRadius.circular(16),
          border: Border.all(color: color.withOpacity(0.2)),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Icon(icon, color: color, size: 28),
            const SizedBox(height: 12),
            Text(value, style: TextStyle(fontSize: 26, fontWeight: FontWeight.bold, color: color)),
            Text(title, style: TextStyle(fontSize: 12, color: Colors.grey.shade700)),
          ],
        ),
      ),
    );
  }
}

class _RoomTile extends StatelessWidget {
  final IconData icon;
  final String label;
  final String tools;
  final Color color;
  final VoidCallback onTap;
  const _RoomTile({
    required this.icon,
    required this.label,
    required this.tools,
    required this.color,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return Material(
      color: Colors.white,
      borderRadius: BorderRadius.circular(16),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(16),
        child: Ink(
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(16),
            border: Border.all(color: const Color(0xFFE2E8F0)),
            boxShadow: [
              BoxShadow(
                color: color.withValues(alpha: 0.08),
                blurRadius: 12,
                offset: const Offset(0, 4),
              ),
            ],
          ),
          child: Padding(
            padding: const EdgeInsets.all(14),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Container(
                  width: 40,
                  height: 40,
                  decoration: BoxDecoration(
                    color: color.withValues(alpha: 0.12),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Icon(icon, color: color, size: 22),
                ),
                const Spacer(),
                Text(label, style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 14)),
                const SizedBox(height: 4),
                Text(tools, style: TextStyle(fontSize: 11, color: Colors.grey.shade600), maxLines: 1, overflow: TextOverflow.ellipsis),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
