document.getElementById("contact-button").addEventListener("click", function () {
    const popup = document.getElementById("phone-popup");
    const ringtone = document.getElementById("ringtone");
  
    // Show the phone popup
    popup.classList.toggle("hidden");
  
    // Play the ringtone
    if (!popup.classList.contains("hidden")) {
      ringtone.currentTime = 0; // Restart the audio
      ringtone.play();
    } else {
      ringtone.pause(); // Stop the audio when hidden
    }
  });
  