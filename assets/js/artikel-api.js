function getApiConfig() {
    const container = document.getElementById('daftar-artikel');
    return {
        container,
        apiUrl: container?.dataset.apiUrl || '/Lab10Web/api/artikel.php',
        csrf: container?.dataset.csrf || '',
        userId: Number(container?.dataset.userId || 0),
        userRole: container?.dataset.userRole || ''
    };
}

function buatElemenArtikel(artikel, config) {
    const item = document.createElement('article');
    item.className = 'card article';

    if (artikel.penulis || artikel.created_at) {
        const meta = document.createElement('div');
        meta.className = 'eyebrow';
        const parts = [];
        if (artikel.penulis) parts.push(`OLEH ${artikel.penulis}`);
        if (artikel.created_at) parts.push(artikel.created_at);
        meta.textContent = parts.join(' · ');
        item.appendChild(meta);
    }

    const judul = document.createElement('h3');
    judul.textContent = artikel.judul;

    const isi = document.createElement('p');
    isi.textContent = artikel.isi;

    item.append(judul, isi);

    const bolehKelola =
        config.csrf &&
        (Number(artikel.user_id) === config.userId || config.userRole === 'admin');

    if (bolehKelola) {
        const actions = document.createElement('div');
        actions.className = 'actions';

        const tombolEdit = document.createElement('button');
        tombolEdit.type = 'button';
        tombolEdit.className = 'link';
        tombolEdit.textContent = 'Ubah (PUT)';
        tombolEdit.addEventListener('click', () => mulaiEditArtikel(artikel));

        const tombolHapus = document.createElement('button');
        tombolHapus.type = 'button';
        tombolHapus.className = 'link danger';
        tombolHapus.textContent = 'Hapus (DELETE)';
        tombolHapus.addEventListener('click', () => hapusArtikel(artikel.id));

        actions.append(tombolEdit, tombolHapus);
        item.appendChild(actions);
    }

    return item;
}

async function loadArtikel() {
    const config = getApiConfig();
    const { container, apiUrl } = config;
    if (!container) return;

    container.textContent = 'Memuat data...';

    try {
        const response = await fetch(apiUrl, {
            headers: { 'Accept': 'application/json' }
        });
        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        if (!Array.isArray(result.data) || result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach((artikel) => {
            container.appendChild(buatElemenArtikel(artikel, config));
        });
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

function mulaiEditArtikel(artikel) {
    const editId = document.getElementById('edit-id');
    const judul = document.getElementById('judul');
    const isi = document.getElementById('isi');
    const title = document.getElementById('form-title');
    const btnSubmit = document.getElementById('btn-submit');
    const btnBatal = document.getElementById('btn-batal');

    if (!editId || !judul || !isi) return;

    editId.value = String(artikel.id);
    judul.value = artikel.judul;
    isi.value = artikel.isi;
    if (title) title.textContent = `Ubah Artikel #${artikel.id} (PUT)`;
    if (btnSubmit) btnSubmit.textContent = 'Simpan Perubahan';
    if (btnBatal) btnBatal.hidden = false;
    judul.focus();
}

function resetFormArtikel() {
    const form = document.getElementById('form-artikel');
    const editId = document.getElementById('edit-id');
    const title = document.getElementById('form-title');
    const btnSubmit = document.getElementById('btn-submit');
    const btnBatal = document.getElementById('btn-batal');

    if (form) form.reset();
    if (editId) editId.value = '';
    if (title) title.textContent = 'Tambah Artikel (POST)';
    if (btnSubmit) btnSubmit.textContent = 'Simpan Artikel';
    if (btnBatal) btnBatal.hidden = true;
}

async function hapusArtikel(id) {
    if (!confirm('Hapus artikel ini?')) return;

    const { apiUrl, csrf } = getApiConfig();
    const pesan = document.getElementById('pesan-api');

    try {
        const response = await fetch(`${apiUrl}?id=${encodeURIComponent(id)}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-Token': csrf
            }
        });
        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }

        if (pesan) pesan.textContent = result.message;
        await loadArtikel();
    } catch (error) {
        if (pesan) pesan.textContent = 'Gagal: ' + error.message;
        console.error(error);
    }
}

function inisialisasiFormArtikel() {
    const form = document.getElementById('form-artikel');
    if (!form) return;

    const btnBatal = document.getElementById('btn-batal');
    if (btnBatal) {
        btnBatal.addEventListener('click', resetFormArtikel);
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const { apiUrl, csrf } = getApiConfig();
        const editId = document.getElementById('edit-id')?.value.trim() || '';
        const payload = {
            judul: document.getElementById('judul').value.trim(),
            isi: document.getElementById('isi').value.trim()
        };
        const pesan = document.getElementById('pesan-api');
        if (pesan) pesan.textContent = 'Mengirim data...';

        const isEdit = editId !== '';
        const targetUrl = isEdit ? `${apiUrl}?id=${encodeURIComponent(editId)}` : apiUrl;
        const method = isEdit ? 'PUT' : 'POST';

        try {
            const response = await fetch(targetUrl, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-Token': csrf
                },
                body: JSON.stringify(payload)
            });
            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || `HTTP ${response.status}`);
            }

            if (pesan) pesan.textContent = result.message;
            resetFormArtikel();
            await loadArtikel();
        } catch (error) {
            if (pesan) pesan.textContent = 'Gagal: ' + error.message;
            console.error(error);
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    loadArtikel();
    inisialisasiFormArtikel();
});
