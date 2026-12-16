import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const faqSearch = document.querySelector('#faq-search');

if (faqSearch) {
    const topics = document.querySelectorAll('.faq-topics button');
    const status = document.querySelector('#faq-status');
    const clear = document.querySelector('#faq-clear');
    const normalise = text => text.trim().toLowerCase().replaceAll('’', "'").replace(/\s+/g, ' ');
    const groups = Array.from(document.querySelectorAll('.faq-group'), group => {
        const heading = group.querySelector('h2');
        const questions = Array.from(group.querySelectorAll('.faq-item'), item => ({
            item,
            text: normalise(item.textContent),
        }));

        return { group, id: heading.id, title: normalise(heading.textContent), questions };
    });

    function filterQuestions() {
        const query = normalise(faqSearch.value);
        const topic = document.querySelector('.faq-topics [aria-pressed="true"]').value;
        let total = 0;

        for (const { group, id, title, questions } of groups) {
            let count = 0;
            const matchesTopic = !topic || topic === id;

            for (const { item, text } of questions) {
                item.hidden = !matchesTopic || !(title.includes(query) || text.includes(query));
                if (!item.hidden) {
                    count++;
                }
            }

            group.hidden = count === 0;
            total += count;
        }

        clear.hidden = !query;
        status.classList.toggle('sr-only', !query);
        if (!total) {
            status.textContent = 'No matching questions. Try a different word or choose another topic.';
        } else {
            status.textContent = total === 1 ? '1 matching question' : `${total} matching questions`;
        }
    }

    for (const topic of topics) {
        topic.addEventListener('click', () => {
            for (const button of topics) {
                button.setAttribute('aria-pressed', button === topic);
            }
            filterQuestions();
        });
    }

    function clearSearch() {
        faqSearch.value = '';
        filterQuestions();
        faqSearch.focus();
    }

    faqSearch.addEventListener('input', filterQuestions);
    faqSearch.addEventListener('keydown', event => {
        if (event.key === 'Escape' && faqSearch.value) {
            event.preventDefault();
            clearSearch();
        }
    });
    clear.addEventListener('click', clearSearch);
    filterQuestions();
}
