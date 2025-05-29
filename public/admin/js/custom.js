function transliterate(text) {
    const ru = {
        'а':'a','б':'b','в':'v','г':'g','д':'d','е':'e','ё':'e','ж':'zh','з':'z','и':'i','й':'y',
        'к':'k','л':'l','м':'m','н':'n','о':'o','п':'p','р':'r','с':'s','т':'t','у':'u','ф':'f',
        'х':'h','ц':'c','ч':'ch','ш':'sh','щ':'shch','ъ':'','ы':'y','ь':'','э':'e','ю':'yu','я':'ya'
    };
    return text.toLowerCase().split('').map(function (char) {
        return ru[char] || char;
    }).join('');
}

function slugify(text) {
    text = transliterate(text);
    return text.toString().toLowerCase()
        .replace(/\s+/g, '-')           // заменяем пробелы на дефисы
        .replace(/[^\w\-]+/g, '')       // удаляем недопустимые символы
        .replace(/\-\-+/g, '-')         // удаляем повторяющиеся дефисы
        .replace(/^-+/, '')             // убираем дефисы спереди
        .replace(/-+$/, '');            // убираем дефисы сзади
}

const titleInput = document.getElementById('title');
if (titleInput) {
    document.getElementById('title').addEventListener('input', function () {
        const slugInput = document.getElementById('slug');

        if (!slugInput.dataset.manualEdit || slugInput.value === '' ) {
            slugInput.value = slugify(this.value);
            slugInput.dataset.manualEdit = false;
        }
    });
}

const slug = document.getElementById('slug');
if(slug) {
    document.getElementById('slug').addEventListener('input', function () {
        this.dataset.manualEdit = true;
    });
}

function confirmDelete(form) {
    event.preventDefault();
    Swal.fire({
        title: 'Вы уверены?',
        text: "Данная операция необратима!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Да, удалить',
        cancelButtonText: 'Отмена'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}
