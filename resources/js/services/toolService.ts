import axios from 'axios';

export interface BcryptResult {
    hash: string;
    cost: number;
}

export interface BcryptVerification {
    valid: boolean;
}

export interface AESResult {
    encrypted: string;
    decrypted: string;
    key: string;
}

export interface RSAResult {
    publicKey: string;
    privateKey: string;
    encrypted: string;
    decrypted: string;
}

export interface HashResult {
    algorithm: string;
    hash: string;
}

// BCrypt services
export const generateBcryptHash = async (password: string, cost: number): Promise<BcryptResult> => {
    const { data } = await axios.post<BcryptResult>(route('tools.bcrypt.generate'), { password, cost });
    return data;
};

export const verifyBcryptHash = async (password: string, hash: string): Promise<BcryptVerification> => {
    const { data } = await axios.post<BcryptVerification>(route('tools.bcrypt.verify'), { password, hash });
    return data;
};

// AES services
export const aesEncrypt = async (data: { key: string; plaintext: string }): Promise<AESResult> => {
    const { data } = await axios.post<AESResult>(route('tools.aes.encrypt'), data);
    return data;
};

export const aesDecrypt = async (data: { key: string; ciphertext: string }): Promise<AESResult> => {
    const { data } = await axios.post<AESResult>(route('tools.aes.decrypt'), data);
    return data;
};

export const generateAESKey = async (): Promise<AESResult> => {
    const { data } = await axios.post<AESResult>(route('tools.aes.generate-key'));
    return data;
};

// RSA services
export const generateRSAKeys = async (): Promise<RSAResult> => {
    const { data } = await axios.post<RSAResult>(route('tools.rsa.generate'));
    return data;
};

export const rsaEncrypt = async (data: { publicKey: string; plaintext: string }): Promise<RSAResult> => {
    const { data } = await axios.post<RSAResult>(route('tools.rsa.encrypt'), data);
    return data;
};

export const rsaDecrypt = async (data: { privateKey: string; ciphertext: string }): Promise<RSAResult> => {
    const { data } = await axios.post<RSAResult>(route('tools.rsa.decrypt'), data);
    return data;
};

// Hash services
export const hashText = async (data: { algorithm: string; text: string }): Promise<HashResult> => {
    const { data } = await axios.post<HashResult>(route('tools.hash.text'), data);
    return data;
};

export const hashFiles = async (files: File[]): Promise<HashResult[]> => {
    const formData = new FormData();
    files.forEach((file) => formData.append('files[]', file));

    const { data } = await axios.post<HashResult[]>(route('tools.hash.files'), formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
    });
    return data;
};

export const verifyHash = async (data: { algorithm: string; original: string; hashed: string }): Promise<HashResult> => {
    const { data } = await axios.post<HashResult>(route('tools.hash.verify'), data);
    return data;
};

// Digital Signature services
export const generateDigitalSignatureKeys = async (): Promise<RSAResult> => {
    const { data } = await axios.post<RSAResult>(route('tools.ds.generate-keys'));
    return data;
};

export const signMessage = async (data: { privateKey: string; message: string }): Promise<RSAResult> => {
    const { data } = await axios.post<RSAResult>(route('tools.ds.sign'), data);
    return data;
};

export const verifySignature = async (data: { publicKey: string; message: string; signature: string }): Promise<RSAResult> => {
    const { data } = await axios.post<RSAResult>(route('tools.ds.verify'), data);
    return data;
};
