// function transliterate(text) {
//     const ru = {
//         'а':'a','б':'b','в':'v','г':'g','д':'d','е':'e','ё':'e','ж':'zh','з':'z','и':'i','й':'y',
//         'к':'k','л':'l','м':'m','н':'n','о':'o','п':'p','р':'r','с':'s','т':'t','у':'u','ф':'f',
//         'х':'h','ц':'c','ч':'ch','ш':'sh','щ':'shch','ъ':'','ы':'y','ь':'','э':'e','ю':'yu','я':'ya'
//     };
//     return text.toLowerCase().split('').map(function (char) {
//         return ru[char] || char;
//     }).join('');
// }
//
// function slugify(text) {
//     text = transliterate(text);
//     return text.toString().toLowerCase()
//         .replace(/\s+/g, '-')           // заменяем пробелы на дефисы
//         .replace(/[^\w\-]+/g, '')       // удаляем недопустимые символы
//         .replace(/\-\-+/g, '-')         // удаляем повторяющиеся дефисы
//         .replace(/^-+/, '')             // убираем дефисы спереди
//         .replace(/-+$/, '');            // убираем дефисы сзади
// }
//
// const titleInput = document.getElementById('title');
// if (titleInput) {
//     document.getElementById('title').addEventListener('input', function () {
//         const slugInput = document.getElementById('slug');
//
//         if (!slugInput.dataset.manualEdit || slugInput.value === '' ) {
//             slugInput.value = slugify(this.value);
//             slugInput.dataset.manualEdit = false;
//         }
//     });
// }
//
// const slug = document.getElementById('slug');
// if(slug) {
//     document.getElementById('slug').addEventListener('input', function () {
//         this.dataset.manualEdit = true;
//     });
// }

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

$(document).ready(function() {
    $('#title').on('input', function() {
        // Получаем значение поля title
        let title = $(this).val();
        // Транслитерация
        let slug = transliterate(title)
            .toLowerCase() // Приводим к нижнему регистру
            .trim()
            .replace(/[\s]+/g, '-')  // Заменяем пробелы на тире
            .replace(/[^\w\-]+/g, '') // Удаляем все символы, кроме букв, цифр и тире
            .replace(/\-\-+/g, '-')   // Удаляем дублирующиеся тире
            .replace(/^-+|-+$/g, '');  // Удаляем тире с начала и конца строки

        // Устанавливаем значение в поле slug
        $('#slug').val(slug);
    });

    function transliterate(text) {
        const translitMap = {
            а: 'a',  б: 'b',  в: 'v',  г: 'g',  д: 'd',  е: 'e',  ё: 'yo',  ж: 'zh',
            з: 'z',  и: 'i',  й: 'y',  к: 'k',  л: 'l',  м: 'm',  н: 'n',  о: 'o',
            п: 'p',  р: 'r',  с: 's',  т: 't',  у: 'u',  ф: 'f',  х: 'kh',  ц: 'ts',
            ч: 'ch', ш: 'sh', щ: 'shch', ы: 'y',  э: 'e',  ю: 'yu',  я: 'ya',
            А: 'a',  Б: 'b',  В: 'v',  Г: 'g',  Д: 'd',  Е: 'e',  Ё: 'yo',  Ж: 'zh',
            З: 'z',  И: 'i',  Й: 'y',  К: 'k',  Л: 'l',  М: 'm',  Н: 'n',  О: 'o',
            П: 'p',  Р: 'r',  С: 's',  Т: 't',  У: 'u',  Ф: 'f',  Х: 'kh',  Ц: 'ts',
            Ч: 'ch', Ш: 'sh', Щ: 'shch', Ы: 'y',  Э: 'e',  Ю: 'yu',  Я: 'ya',
            // Латинские буквы остаются без изменений
            ' ': '-' // Заменяем пробелы на тире
        };

        return text.split('').map(char => translitMap[char] || char).join('');
    }
});
