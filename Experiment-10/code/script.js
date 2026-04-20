const apiBtn = document.getElementById('apiBtn');
const apiResult = document.getElementById('apiResult');

if (apiBtn && apiResult) {
  apiBtn.addEventListener('click', async () => {
    apiResult.textContent = 'Loading from public API...';

    try {
      const response = await fetch('https://jsonplaceholder.typicode.com/users');
      if (!response.ok) {
        throw new Error('API request failed.');
      }

      const users = await response.json();
      const randomUser = users[Math.floor(Math.random() * users.length)];

      apiResult.innerHTML = `
        <strong>${randomUser.name}</strong><br />
        Username: ${randomUser.username}<br />
        Email: ${randomUser.email}<br />
        City: ${randomUser.address.city}
      `;
    } catch (err) {
      apiResult.textContent = err.message;
    }
  });
}
