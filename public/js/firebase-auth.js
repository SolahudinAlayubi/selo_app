import { initializeApp } from "https://www.gstatic.com/firebasejs/13.1.0/firebase-app.js";
import { getAuth, GoogleAuthProvider, signInWithPopup } from "https://www.gstatic.com/firebasejs/13.1.0/firebase-auth.js";

const firebaseConfig = {
    apiKey: "AIzaSyA7mbDAFrY117JzZ29IQmVMhLOjc9dfX6k",
    authDomain: "selo-1c713.firebaseapp.com",
    projectId: "selo-1c713",
    storageBucket: "selo-1c713.firebasestorage.app",
    messagingSenderId: "595709324541",
    appId: "1:595709324541:web:277f07c2702ecbc04f6294",
    measurementId: "G-HESL18SFJT"
};

const app = initializeApp(firebaseConfig);
const auth = getAuth(app);
const provider = new GoogleAuthProvider();

document.addEventListener('DOMContentLoaded', () => {
    const googleBtn = document.getElementById('google-login-btn');
    
    if (googleBtn) {
        googleBtn.addEventListener('click', () => {
            signInWithPopup(auth, provider)
                .then((result) => {
                    const user = result.user;
                    const email = user.email;
                    const name = user.displayName;

                    // Mengarahkan fetch ke URL Controller MVC
                    const baseUrl = typeof BASEURL !== 'undefined' ? BASEURL : (window.location.origin + '/selo-app1/public');

                    fetch(baseUrl + '/auth/googleLoginAjax', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ email: email, name: name })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            window.location.href = baseUrl + '/admin';
                        } else {
                            alert('Gagal masuk: ' + data.message);
                        }
                    })
                    .catch((error) => {
                        console.error('Error:', error);
                    });

                }).catch((error) => {
                    console.error("Error Google Login:", error.message);
                });
        });
    }
});