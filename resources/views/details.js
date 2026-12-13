document.addEventListener('DOMContentLoaded', () => {
    const inquirySection = document.getElementById('inquiry-section');
    const detailsInput = document.getElementById('rental_investment_details');
    const inquiryTypeInput = document.querySelector('input[name="inquiry_type"]');
    const propertyTitleInput = document.querySelector('input[name="property_title"]');

    const propertyTitle = propertyTitleInput
        ? propertyTitleInput.value
        : document.querySelector('h1')?.textContent?.trim() || 'Property';

    // Функција за избор на тип на прашање и скролање до формата
    window.selectPropertyInquiry = function (type) {
        if (inquiryTypeInput) {
            inquiryTypeInput.value = type;
        }

        if (detailsInput && type !== 'General Inquiry') {
            detailsInput.value = `${type} — ${propertyTitle}`;
        }

        if (inquirySection) {
            inquirySection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Фокус на првото поле по кратко време
        setTimeout(() => {
            document.getElementById('full_name')?.focus({ preventScroll: true });
        }, 500);
    };

    // Поврзување на копчињата ако не користиш Alpine.js директиви
    document.querySelectorAll('[data-inquiry-type]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const type = btn.getAttribute('data-inquiry-type') || 'General Inquiry';
            window.selectPropertyInquiry(type);
        });
    });

    // Опционално: клик на мала слика од десниот колаж ја менува со главната слика
    const mainImage = document.getElementById('main-property-image');
    const sideImages = document.querySelectorAll('[data-gallery-thumb]');

    if (mainImage && sideImages.length > 0) {
        sideImages.forEach((thumb) => {
            thumb.addEventListener('click', () => {
                const currentMainSrc = mainImage.src;
                mainImage.src = thumb.src;
                thumb.src = currentMainSrc;
            });
        });
    }
});

// Ако користиш Alpine.js во Blade шаблонот:
document.addEventListener('alpine:init', () => {
    Alpine.data('remPropertyPage', (initialType = 'General Inquiry', propertyTitle = '') => ({
        inquiryType: initialType,
        propertyTitle: propertyTitle,
        selectInquiry(type) {
            this.inquiryType = type;
            const el = document.getElementById('inquiry-section');
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    }));
});