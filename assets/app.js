document.addEventListener('DOMContentLoaded', () => {
    const descInput = document.getElementById('pollDesc');
    const descCounter = document.getElementById('descCounter');
    if (descInput && descCounter) {
        descInput.addEventListener('input', () => {
            descCounter.textContent = String(descInput.value.length);
        });
    }

    const coverInput = document.getElementById('coverImage');
    const previewImg = document.getElementById('imagePreview');
    if (coverInput && previewImg) {
        coverInput.addEventListener('change', () => {
            const file = coverInput.files && coverInput.files[0];
            if (!file) {
                previewImg.style.display = 'none';
                previewImg.src = '';
                return;
            }
            if (file.size > 1048576) {
                alert('Secilen dosya 1 MB sinirini asiyor.');
                coverInput.value = '';
                previewImg.style.display = 'none';
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = String(e.target?.result || '');
                previewImg.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    }

    const addOptionBtn = document.getElementById('addOptionBtn');
    const optionsContainer = document.getElementById('optionsContainer');
    if (addOptionBtn && optionsContainer) {
        addOptionBtn.addEventListener('click', () => {
            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'options[]';
            input.placeholder = 'Yeni secenek';
            optionsContainer.appendChild(input);
        });
    }

    const createPollForm = document.getElementById('createPollForm');
    if (createPollForm) {
        createPollForm.addEventListener('submit', (event) => {
            const titleVal = (document.getElementById('pollTitle')?.value || '').trim();
            const descVal = (descInput?.value || '').trim();
            const optionInputs = Array.from(createPollForm.querySelectorAll('input[name="options[]"]'));
            const filledOptions = optionInputs.filter((el) => el.value.trim().length > 0);

            if (titleVal.length < 4 || descVal.length < 10 || filledOptions.length < 2) {
                event.preventDefault();
                alert('Lutfen gecerli bir baslik (en az 4), aciklama (en az 10) ve en az 2 secenek girin.');
            }
        });
    }
});