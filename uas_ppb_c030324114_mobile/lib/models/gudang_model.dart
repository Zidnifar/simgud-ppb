class Gudang {
  final String id;
  final String namaGudang;
  final String jenisGudang;
  final double luas;
  final double volume;
  final String? keterangan;

  Gudang({
    required this.id,
    required this.namaGudang,
    required this.jenisGudang,
    required this.luas,
    required this.volume,
    this.keterangan,
  });

  factory Gudang.fromJson(Map<String, dynamic> json) {
    return Gudang(
      id: json['id'].toString(),
      namaGudang: json['nama_gudang'] ?? '',
      jenisGudang: json['jenis_gudang'] ?? '',
      luas: double.tryParse(json['luas'].toString()) ?? 0,
      volume: double.tryParse(json['volume'].toString()) ?? 0,
      keterangan: json['keterangan'],
    );
  }
}
