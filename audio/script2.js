// Get elements
const chatBox = document.getElementById("chat-box");
const sendMessageButton = document.getElementById("send-message-button");
const userInput = document.getElementById("user-input");
const notificationSound = document.getElementById("notification-sound");

// Array of predefined bot replies
// Array of predefined bot replies
const botReplies = [
    "Welcome to our hospital! How can I assist you today?",
    "You can book an online lab test by visiting our lab test section.",
    "Do you need help finding a doctor or specialist?",
    "Our hospital provides 24/7 emergency services.",
    "Would you like to know about our health check-up packages?",
    "You can view your lab test results online. Need help with that?",
    "What type of lab test are you looking to book today?",
    "We offer home sample collection for lab tests. Interested?",
    "Our consultation timings are from 9 AM to 7 PM. Would you like to book an appointment?",
    "Do you need assistance with your prescription or medication?",
    "We have specialists in cardiology, orthopedics, and neurology. Which department are you looking for?",
    "You can contact our support team at (123) 456-7890 for further assistance.",
    "Have you checked out our health tips section on the website?",
    "Would you like to register for our patient portal to manage your records online?",
    "Do you want to know the estimated costs for a specific lab test?",
    "We accept most insurance plans. Do you need help with insurance processing?",
    "Our lab test results are typically available within 24-48 hours. Need more details?",
    "We also offer teleconsultation services. Would you like to schedule one?",
    "Are you looking for information on vaccinations or immunizations?",
    "Let me know if you have questions about hospital billing or payment options.",
  ];
  

let replyIndex = 0;

// Function to add a message to the chat
function addMessage(text, sender) {
  const messageDiv = document.createElement("div");
  messageDiv.classList.add("message", sender);
  messageDiv.textContent = text;
  chatBox.appendChild(messageDiv);

  // Scroll to the bottom of the chat
  chatBox.scrollTop = chatBox.scrollHeight;
}

// Function to handle sending a message
function handleSendMessage() {
  const userMessage = userInput.value.trim();

  if (userMessage) {
    // Add user message to the chat
    addMessage(userMessage, "user");
    userInput.value = "";

    // Play notification sound
    notificationSound.currentTime = 0;
    notificationSound.play();

    // Add bot reply after a short delay
    setTimeout(() => {
      const botReply = botReplies[replyIndex % botReplies.length];
      addMessage(botReply, "bot");
      replyIndex++;
    }, 1000); // 1-second delay for bot reply
  }
}

// Event listener for the "Send" button
sendMessageButton.addEventListener("click", handleSendMessage);

// Allow pressing "Enter" to send a message
userInput.addEventListener("keypress", (event) => {
  if (event.key === "Enter") {
    handleSendMessage();
  }
});
