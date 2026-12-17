<div class="modal-backdrop" id="incidentModal">
  <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="incidentModalTitle">
    <div class="modal-header">
      <div>
        <span class="modal-eyebrow">Prosedur darurat TLP:AMBER/RED</span>
        <h2 id="incidentModalTitle">Formulir pelaporan insiden siber</h2>
      </div>
      <button type="button" class="modal-close" id="closeModalBtn" aria-label="Tutup formulir">&times;</button>
    </div>

    <form id="incidentForm" action="{{ route('incidents.store') }}" method="POST" class="modal-form-stack">
      @csrf
      <div class="form-group">
        <label for="incidentInstansi">Instansi / organisasi pelapor *</label>
        <input type="text" id="incidentInstansi" name="instansi" required placeholder="Nama instansi atau pengelola IIV">
      </div>
      <div class="form-grid">
        <div class="form-group">
          <label for="incidentTlp">Klasifikasi TLP *</label>
          <select id="incidentTlp" name="tlp">
            <option value="TLP:RED">TLP:RED (Sangat Rahasia)</option>
            <option value="TLP:AMBER" selected>TLP:AMBER (Terbatas)</option>
            <option value="TLP:GREEN">TLP:GREEN (Komunitas)</option>
          </select>
        </div>
        <div class="form-group">
          <label for="incidentKritikalitas">Tingkat kritikalitas *</label>
          <select id="incidentKritikalitas" name="kritikalitas">
            <option value="P1">Kritis (P1), sistem lumpuh</option>
            <option value="P2">Tinggi (P2), gangguan utama</option>
            <option value="P3">Sedang (P3), anomali atau intrusi</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label for="incidentJenis">Jenis insiden *</label>
        <select id="incidentJenis" name="jenis_insiden">
          <option value="Ransomware / enkripsi sistem">Ransomware / enkripsi sistem</option>
          <option value="Kebocoran data">Kebocoran data</option>
          <option value="Web defacement / pengambilalihan akun">Web defacement / pengambilalihan akun</option>
          <option value="Serangan DDoS">Serangan DDoS</option>
          <option value="Malware / APT">Malware / APT</option>
          <option value="Eksploitasi kerentanan / RCE">Eksploitasi kerentanan / RCE</option>
        </select>
      </div>
      <div class="form-group">
        <label for="incidentKronologi">Kronologi dan IP atau domain terdampak *</label>
        <textarea id="incidentKronologi" name="kronologi" rows="3" required placeholder="Cantumkan waktu kejadian, IP atau URL terdampak, dan kontak PIC."></textarea>
      </div>
      <button type="submit" class="btn-emergency-full">
        Kirim laporan ke csirt@rad.net.id
      </button>
    </form>
  </div>
</div>
