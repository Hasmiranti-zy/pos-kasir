# Logbook Pengerjaan Proyek

## Anggota 1 – Infrastruktur & Jaringan

| Tanggal | Aktivitas | Bukti / Output |
| :--- | :--- | :--- |
| 17 Des 2026 | Konfigurasi firewall UFW (port 22, 3000, 2377, 7946, 4789) | `bukti/ufw-status.png` |
| 17 Des 2026 | Reset cluster lama & inisialisasi Docker Swarm Manager (`60200124121`, ID `clnjkito11cod24vhzvxl95cy`) serta penambahan label `role=manager`, `storage=rustfs` | `bukti/swarm-node-ls.png` |
| 17 Des 2026 | Pembuatan overlay network `pos-network` (`10.0.1.0/24`, attachable) | `bukti/overlay-network.png` |
| 17 Des 2026 | Pembuatan diagram arsitektur cluster Docker Swarm | `bukti/arsitektur.png` |
| 17 Des 2026 | Clone VM ke-2 (`worker-01`), ubah hostname, dan join ke Docker Swarm Manager (`60200124121`) | `bukti/swarm-node-ls-2node.png`, `bukti/worker-join.png` |
| [Menyusul] | Uji drain node setelah deploy stack | `bukti/drain-node-sebelum.png`, `bukti/drain-node-sesudah.png` |
