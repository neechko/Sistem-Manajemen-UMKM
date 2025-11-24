// Script JS untuk Sistem Manajemen UMKM

// Fungsi untuk menampilkan konfirmasi delete
function confirmDelete(name) {
    return confirm('Apakah Anda yakin ingin menghapus ' + name + '?');
}

// Fungsi untuk format rupiah
function formatRupiah(value) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(value);
}

// Fungsi untuk print data
function printData() {
    window.print();
}

// Fungsi untuk export ke CSV
function exportCSV(filename = 'data.csv') {
    let csv = [];
    let rows = document.querySelectorAll('table tr');
    
    for (let i = 0; i < rows.length; i++) {
        let row = [], cols = rows[i].querySelectorAll('td, th');
        
        for (let j = 0; j < cols.length - 1; j++) {
            row.push(cols[j].innerText);
        }
        
        csv.push(row.join(','));
    }
    
    downloadCSV(csv.join('\n'), filename);
}

// Fungsi untuk download file
function downloadCSV(csv, filename) {
    let csvFile;
    let downloadLink;
    
    csvFile = new Blob([csv], {type: 'text/csv'});
    downloadLink = document.createElement('a');
    downloadLink.setAttribute('href', URL.createObjectURL(csvFile));
    downloadLink.setAttribute('download', filename);
    downloadLink.click();
}

// Fungsi untuk validasi format email
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Fungsi untuk validasi nomor telepon
function validatePhone(phone) {
    const re = /^(\+62|62|0)[0-9]{9,12}$/;
    return re.test(phone.replace(/[-\s]/g, ''));
}

// Fungsi untuk format tanggal
function formatDate(date) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(date).toLocaleDateString('id-ID', options);
}

// Fungsi untuk show loading
function showLoading() {
    document.body.style.cursor = 'wait';
}

// Fungsi untuk hide loading
function hideLoading() {
    document.body.style.cursor = 'auto';
}

// Fungsi untuk scroll ke top
function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Event listener untuk tombol back to top
document.addEventListener('DOMContentLoaded', function() {
    // Auto hide alert setelah 5 detik
    let alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
    
    // Validate form on change
    let forms = document.querySelectorAll('form');
    forms.forEach(form => {
        let inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                if (this.value.trim() === '') {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
        });
    });
});

// Fungsi untuk clear form
function clearForm(formId) {
    document.getElementById(formId).reset();
}

// Fungsi untuk check data before submit
function validateFormData(formId) {
    let form = document.getElementById(formId);
    let inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (input.value.trim() === '') {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}
