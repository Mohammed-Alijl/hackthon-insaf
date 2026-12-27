import Alpine from 'alpinejs';
import { createIcons, Scale, Search, ShieldCheck, FilePlus2, TriangleAlert, Info, RotateCcw, LockKeyhole, ChevronLeft, Lightbulb, BookOpen } from 'lucide';

Alpine.start();
createIcons({ icons: { Scale, Search, ShieldCheck, FilePlus2, TriangleAlert, Info, RotateCcw, LockKeyhole, ChevronLeft, Lightbulb, BookOpen } });

const tabs = document.querySelectorAll('[data-tab]');
function selectTab() {
    const active = location.hash.slice(1) || (location.pathname === '/reports' ? 'report' : 'lookup');
    tabs.forEach(tab => {
        if (tab.dataset.tab === active) tab.setAttribute('aria-current', 'location');
        else tab.removeAttribute('aria-current');
    });
}
selectTab();
window.addEventListener('hashchange', selectTab);

const evidence = document.querySelector('#evidences');
evidence?.addEventListener('change', () => {
    const files = Array.from(evidence.files);
    evidence.setCustomValidity(files.length > 3 ? 'اختر ثلاث صور على الأكثر.' :
        files.some(file => file.size > 2 * 1024 * 1024) ? 'حجم كل صورة يجب ألا يتجاوز ٢ ميغابايت.' : '');
    evidence.reportValidity();
});

const result = document.querySelector('#lookup-result');
result?.focus({ preventScroll: true });
result?.scrollIntoView({ block: 'nearest' });
const phone = document.querySelector('#lookup-phone');
phone?.addEventListener('input', () => result?.remove());
phone?.form.elements.country.addEventListener('change', () => result?.remove());
window.addEventListener('pagehide', () => {
    document.querySelectorAll('form').forEach(form => form.reset());
    result?.remove();
});

// Prevent accidental double taps while the browser uploads the evidence.
const reportForm = evidence?.form;
if (reportForm) {
    const submit = reportForm.querySelector('button[type="submit"]');
    const label = submit.textContent;
    reportForm.addEventListener('submit', event => {
        if (submit.disabled) {
            event.preventDefault();
            return;
        }
        submit.disabled = true;
        submit.textContent = 'جارٍ إرسال البلاغ…';
    });
    window.addEventListener('pageshow', () => {
        submit.disabled = false;
        submit.textContent = label;
    });
}
