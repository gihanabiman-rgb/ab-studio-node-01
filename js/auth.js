// js/auth.js

// Registration Function
async function handleRegister(event) {
    event.preventDefault();
    
    const email = document.getElementById('regEmail').value;
    const password = document.getElementById('regPassword').value;
    const name = document.getElementById('regName').value;
    const phone = document.getElementById('regPhone').value;

    try {
        // 1. Firebase Auth හරහා User කෙනෙක් හැදීම
        const userCredential = await firebase.auth().createUserWithEmailAndPassword(email, password);
        const user = userCredential.user;

        // 2. Firestore එකේ පරිශීලක දත්ත ගබඩා කිරීම
        await firebase.firestore().collection('users').doc(user.uid).set({
            uid: user.uid,
            name: name,
            email: email,
            phone: phone,
            role: 'user', // Default role එක user ලෙස සකසයි
            createdAt: new Date().toISOString()
        });

        alert("සාර්ථකව ලියාපදිංචි වුණා!");
        window.location.href = 'index.php'; // රෙජිස්ටර් වූ පසු home page එකට යවයි

    } catch (error) {
        console.error("Error during registration:", error);
        alert("ලියාපදිංචි වීමේදී දෝෂයක් ඇති වුණා: " + error.message);
    }
}

// ලොගින් වූ පසු PHP Session එකට දත්ත යැවීම (මෙය වැදගත්)
firebase.auth().onAuthStateChanged(user => {
    if (user) {
        // මෙතැනදී අවශ්‍ය නම් AJAX එකක් මගින් PHP Session එකට User ID එක යැවිය හැක
        console.log("User is logged in:", user.uid);
    }
});