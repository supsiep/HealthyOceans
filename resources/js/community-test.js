const form = document.querySelector('#post-form');
const input = document.querySelector('#post-content');
const imageInput = document.querySelector('#image-upload');
const postsList = document.querySelector('#posts-list');

let posts = JSON.parse(localStorage.getItem('community-posts')) || [];

function savePosts() {
    localStorage.setItem('community-posts', JSON.stringify(posts));
}

function renderPosts() {
    postsList.innerHTML = '';

    posts.forEach((post) => {
        const article = document.createElement('article');
        article.classList.add('community-post');

        const text = document.createElement('p');
        text.textContent = post.content;
        article.appendChild(text);

        if (post.image) {
            const image = document.createElement('img');
            image.src = post.image;
            image.alt = 'Afbeelding bij post';
            image.classList.add('community-post-image');
            article.appendChild(image);
        }

        const date = document.createElement('small');
        date.textContent = post.date;
        article.appendChild(date);

        postsList.appendChild(article);
    });
}

form.addEventListener('submit', (event) => {
    event.preventDefault();

    const content = input.value.trim();
    const file = imageInput.files[0];

    if (!content && !file) {
        return;
    }

    const createPost = (image = null) => {
        posts.unshift({
            content,
            image,
            date: new Date().toLocaleString(),
        });

        savePosts();
        renderPosts();
        form.reset();
    };

    if (file) {
        const reader = new FileReader();

        reader.onload = () => {
            createPost(reader.result);
        };

        reader.readAsDataURL(file);
    } else {
        createPost();
    }
});

renderPosts();