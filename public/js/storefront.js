// Trợ lý tư vấn sản phẩm: giữ nguyên request, CSRF và xử lý kết quả.
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('as-chat-toggle');
    const closeBtn = document.getElementById('as-chat-close');
    const chatBox = document.getElementById('as-chat-box');
    const chatForm = document.getElementById('as-chat-form');
    const chatInput = document.getElementById('as-chat-input');
    const messagesEl = document.getElementById('as-chat-messages');

    if (!toggleBtn || !chatBox || !chatForm) return;

    toggleBtn.addEventListener('click', function () {
        chatBox.classList.toggle('open');
        if (chatBox.classList.contains('open')) chatInput.focus();
    });

    closeBtn?.addEventListener('click', function () {
        chatBox.classList.remove('open');
    });

    function themTinNhan(text, loai) {
        const div = document.createElement('div');
        div.className = 'as-chat-msg ' + loai;
        div.textContent = text;
        messagesEl.appendChild(div);
        messagesEl.scrollTop = messagesEl.scrollHeight;
        return div;
    }

    chatForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        const noiDung = chatInput.value.trim();
        if (!noiDung) return;

        themTinNhan(noiDung, 'user');
        chatInput.value = '';
        chatInput.disabled = true;

        const loadingEl = themTinNhan('Đang tra cứu...', 'bot');

        try {
            const res = await fetch(chatForm.dataset.chatUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || chatForm.dataset.csrfToken
                },
                body: JSON.stringify({ tin_nhan: noiDung })
            });

            const data = await res.json();
            loadingEl.textContent = data.tra_loi || 'Ngoài phạm vi';
        } catch (err) {
            loadingEl.textContent = 'Lỗi kết nối.';
        } finally {
            chatInput.disabled = false;
            chatInput.focus();
        }
    });
});
