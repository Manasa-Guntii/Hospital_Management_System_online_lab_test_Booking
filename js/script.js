// Search functionality
// Pre-defined search keys and their corresponding actions
const searchKeys = {
    cardiologist: "cardiologist.php",
    urologist: "urologist.php",
    endocrinologist: "endocrinologist.php",
    test1: "test1.php",
    services: "services.html",
    // Add more keys and actions here
};

// Get references to the search bar and message display
const searchBar = document.getElementById("search-bar");
const message = document.getElementById("message");

// Listen for input in the search bar
searchBar.addEventListener("input", (event) => {
    const query = event.target.value.toLowerCase().trim(); // Get the user input in lowercase

    // Check if the query matches any key
    if (searchKeys[query]) {
        // If a match is found, update the message and provide a clickable link
        message.innerHTML = `Match found! <a href="${searchKeys[query]}" style="color:blue;">Go to ${query}</a>`;
    } else if (query === "") {
        // If input is empty, reset the message
        message.textContent = "Type something to search...";
    } else {
        // If no match is found, show a 'no match' message
        message.textContent = "No matching result. Try another search.";
    }
});

// Optional: Press 'Enter' to navigate directly
searchBar.addEventListener("keydown", (event) => {
    if (event.key === "Enter") {
        const query = searchBar.value.toLowerCase().trim();
        if (searchKeys[query]) {
            window.location.href = searchKeys[query]; // Navigate to the matched page
        } else {
            alert("No matching result found!");
        }
    }
});


function startVoiceRecognition() {
    try {
        const recognition = new (window.SpeechRecognition || window.webkitSpeechRecognition)();
        recognition.lang = "en-US";

        recognition.onstart = () => {
            console.log("Voice recognition started. Speak now.");
        };

        recognition.onresult = (event) => {
            const speechResult = event.results[0][0].transcript.toLowerCase().trim();
            console.log("Recognized speech:", speechResult);

            // Check for specializations and redirect
            if (speechResult.includes("cardiologist")) {
                window.location.href = "cardiologist.php";  // Redirect to the cardiologist page
            } else if (speechResult.includes("urologist")) {
                window.location.href = "urologist.php";  // Redirect to the urologist page
            } else if (speechResult.includes("endocrinologist")) {
                window.location.href = "endocrinologist.php";  // Redirect to the endocrinologist page
            } else if (speechResult.includes("test")) {
                window.location.href = "test1.php";  // Redirect to test1.php
            } else {
                alert(`No matching page found for "${speechResult}". Please try again.`);
            }
        };

        recognition.onerror = (event) => {
            console.error("Speech recognition error:", event.error);
            alert("Error with speech recognition: " + event.error);
        };

        recognition.onend = () => {
            console.log("Voice recognition ended.");
        };

        recognition.start();
    } catch (error) {
        console.error("Speech recognition is not supported in this browser:", error);
        alert("Speech recognition is not supported in this browser.");
    }
}


    // Play/Pause Video
    const video = document.querySelector('.video-container video');
    const videoOverlay = document.querySelector('.video-overlay');
    let isPlaying = true;

    videoOverlay.addEventListener('click', () => {
        if (isPlaying) {
            video.pause();
            videoOverlay.querySelector('h3').textContent = 'Click to Play';
        } else {
            video.play();
            videoOverlay.querySelector('h3').textContent = 'State-of-the-Art Lab Services';
        }
        isPlaying = !isPlaying;
    });

    // Navigate to specific test pages
    const testButtons = document.querySelectorAll('.test-button');
    testButtons.forEach((button) => {
        button.addEventListener('click', (event) => {
            const testPage = button.getAttribute('onclick').split('=')[1].replace(/'/g, '');
            window.location.href = testPage;
        });
    });

    // Smooth Scroll for Navigation (Optional)
    const navLinks = document.querySelectorAll('.nav-links a');
    navLinks.forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            const targetId = event.target.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
// Placeholder for JavaScript functionality

// Example: Button click event for booking appointments
document.querySelectorAll('.book-btn').forEach(button => {
    button.addEventListener('click', () => {
        alert('Appointment booked successfully!');
    });
});

// IVRS Button Function

   // Set up WebRTC Video Chat
   let localStream;
   let remoteStream;
   let peerConnection;
   const videoChatModal = document.getElementById('videoChatModal');
   const startVideoChatBtn = document.getElementById('startVideoChatBtn');
   const endChatBtn = document.getElementById('endChatBtn');
   const localVideo = document.getElementById('localVideo');
   const remoteVideo = document.getElementById('remoteVideo');

   startVideoChatBtn.addEventListener('click', startVideoChat);
   endChatBtn.addEventListener('click', endChat);

   async function startVideoChat() {
       // Show the video chat modal
       videoChatModal.style.display = 'block';

       // Get local video stream
       localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
       localVideo.srcObject = localStream;

       // Set up peer connection
       peerConnection = new RTCPeerConnection();

       // Add the local stream to the peer connection
       localStream.getTracks().forEach(track => {
           peerConnection.addTrack(track, localStream);
       });

       // Listen for remote stream
       peerConnection.ontrack = event => {
           remoteStream = event.streams[0];
           remoteVideo.srcObject = remoteStream;
       };

       // Create an offer and send it to the other peer (simulated here)
       const offer = await peerConnection.createOffer();
       await peerConnection.setLocalDescription(offer);
       // In a real application, you would send the offer to the remote peer via signaling (e.g., WebSocket, Socket.io)
   }

   function endChat() {
       // Close the video chat and stop the streams
       peerConnection.close();
       localStream.getTracks().forEach(track => track.stop());
       videoChatModal.style.display = 'none';
   }
