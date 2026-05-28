function encrypt(string, key) {
    let result = '';
    const keyLen = key.length;

    for (let i = 0; i < string.length; i++) {
        const charCode = string.charCodeAt(i);

        // PHP substr behavior: (-1) means last character
        const keyIndex = (i % keyLen) - 1;
        const realKeyIndex = keyIndex < 0 ? keyLen - 1 : keyIndex;
        const keyCharCode = key.charCodeAt(realKeyIndex);

        result += String.fromCharCode(charCode + keyCharCode);
    }

    return btoa(result); // base64_encode
}

function decrypt(string, key) {
    let result = '';
    string = atob(string); // base64_decode
    const keyLen = key.length;

    for (let i = 0; i < string.length; i++) {
        const charCode = string.charCodeAt(i);

        const keyIndex = (i % keyLen) - 1;
        const realKeyIndex = keyIndex < 0 ? keyLen - 1 : keyIndex;
        const keyCharCode = key.charCodeAt(realKeyIndex);

        result += String.fromCharCode(charCode - keyCharCode);
    }

    return result;
}
