class ServisModel {
  final int id;
  final String kodeServis;
  final String? namaPelanggan;
  final String? noHpPelanggan;
  final String jenisPerangkat;
  final String? merek;
  final String? model;
  final String keluhan;
  final String status;
  final double biaya;
  final String? tanggalMasuk;
  final String? tanggalSelesai;
  final String? catatan;

  ServisModel({
    required this.id,
    required this.kodeServis,
    this.namaPelanggan,
    this.noHpPelanggan,
    required this.jenisPerangkat,
    this.merek,
    this.model,
    required this.keluhan,
    required this.status,
    this.biaya = 0,
    this.tanggalMasuk,
    this.tanggalSelesai,
    this.catatan,
  });

  factory ServisModel.fromJson(Map<String, dynamic> j) {
    return ServisModel(
      id: int.tryParse('${j['id']}') ?? 0,
      kodeServis: j['kode_servis']?.toString() ?? '',
      namaPelanggan: j['nama_pelanggan']?.toString(),
      noHpPelanggan: j['no_hp_pelanggan']?.toString(),
      jenisPerangkat: j['jenis_perangkat']?.toString() ?? 'Laptop',
      merek: j['merek']?.toString(),
      model: j['model']?.toString(),
      keluhan: j['keluhan']?.toString() ?? '',
      status: j['status']?.toString() ?? 'Masuk',
      biaya: double.tryParse('${j['biaya']}') ?? 0,
      tanggalMasuk: j['tanggal_masuk']?.toString(),
      tanggalSelesai: j['tanggal_selesai']?.toString(),
      catatan: j['catatan']?.toString(),
    );
  }

  String get deviceLabel {
    final parts = [jenisPerangkat, if (merek != null && merek!.isNotEmpty) merek, if (model != null && model!.isNotEmpty) model];
    return parts.join(' ');
  }
}

class StatsModel {
  final int total;
  final int selesai;
  final int proses;
  final int pending;
  final double pendapatan;
  final int stokRendah;
  final int pelanggan;

  StatsModel({
    this.total = 0,
    this.selesai = 0,
    this.proses = 0,
    this.pending = 0,
    this.pendapatan = 0,
    this.stokRendah = 0,
    this.pelanggan = 0,
  });

  factory StatsModel.fromJson(Map<String, dynamic> j) {
    return StatsModel(
      total: int.tryParse('${j['total']}') ?? 0,
      selesai: int.tryParse('${j['selesai']}') ?? 0,
      proses: int.tryParse('${j['proses']}') ?? 0,
      pending: int.tryParse('${j['pending']}') ?? 0,
      pendapatan: double.tryParse('${j['pendapatan']}') ?? 0,
      stokRendah: int.tryParse('${j['stok_rendah']}') ?? 0,
      pelanggan: int.tryParse('${j['pelanggan']}') ?? 0,
    );
  }
}

class SparepartModel {
  final int id;
  final String nama;
  final String? kategori;
  final int stok;
  final double harga;
  final String? supplier;

  SparepartModel({
    required this.id,
    required this.nama,
    this.kategori,
    this.stok = 0,
    this.harga = 0,
    this.supplier,
  });

  factory SparepartModel.fromJson(Map<String, dynamic> j) {
    return SparepartModel(
      id: int.tryParse('${j['id']}') ?? 0,
      nama: j['nama']?.toString() ?? '',
      kategori: j['kategori']?.toString(),
      stok: int.tryParse('${j['stok']}') ?? 0,
      harga: double.tryParse('${j['harga']}') ?? 0,
      supplier: j['supplier']?.toString(),
    );
  }
}
