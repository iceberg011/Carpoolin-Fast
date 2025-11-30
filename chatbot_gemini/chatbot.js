document.addEventListener("DOMContentLoaded", function () {
  // Éléments d'interface
  const homeContainer = document.getElementById("home-container");
  const chatbotOverlay = document.getElementById("chatbot-overlay");
  const startButton = document.getElementById("start-button");
  const closeButton = document.getElementById("close-button");
  const messagesContainer = document.getElementById("chatbot-messages");
  const userInput = document.getElementById("user-input");
  const sendButton = document.getElementById("send-button");

  // Fonction pour ouvrir le chatbot
  function openChatbot() {
    homeContainer.style.display = "none";
    chatbotOverlay.style.display = "block";

    // Ajout du message de bienvenue si c'est la première ouverture
    if (messagesContainer.children.length === 0) {
      addMessage(
        "Bonjour ! Je suis l'assistant de covoiturage étudiant. Comment puis-je vous aider ?",
        false
      );
    }
  }

  // Fonction pour fermer le chatbot
  function closeChatbot() {
    chatbotOverlay.style.display = "none";
    homeContainer.style.display = "block";
  }

  // Écouteurs d'événements
  startButton.addEventListener("click", openChatbot);
  closeButton.addEventListener("click", closeChatbot);

  // Votre fonctionnalité de chat originale
  function addMessage(text, isUser) {
    const messageDiv = document.createElement("div");
    messageDiv.classList.add(
      "message",
      isUser ? "user-message" : "bot-message"
    );
    messageDiv.textContent = text;
    messagesContainer.appendChild(messageDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
  }

  async function handleSend() {
    const userMessage = userInput.value.trim();
    if (!userMessage) return;

    addMessage(userMessage, true);
    userInput.value = "";
    userInput.disabled = true;
    sendButton.disabled = true;

    const typing = document.createElement("div");
    typing.textContent = "Je recherche...";
    typing.classList.add("bot-message", "message");
    messagesContainer.appendChild(typing);

    try {
      const response = await fetch("chatbot.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ prompt: userMessage }),
      });

      const data = await response.json();
      messagesContainer.removeChild(typing);
      addMessage(data.reply, false);
    } catch (error) {
      messagesContainer.removeChild(typing);
      addMessage("Erreur de connexion au serveur", false);
    }

    userInput.disabled = false;
    sendButton.disabled = false;
    userInput.focus();
  }

  sendButton.addEventListener("click", handleSend);
  userInput.addEventListener("keypress", (e) => {
    if (e.key === "Enter") handleSend();
  });
});
