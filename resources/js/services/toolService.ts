import axios from 'axios';
import { route } from 'ziggy-js';

export interface BcryptResult {
    hash: string;
    cost: number;
}

export interface BcryptVerification {
    match: boolean;
    hash?: string;
    hash_masked?: string;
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

export interface HashEntry {
    hash: string;
    algorithm_name: string;
    bit_length: number;
    hex_length: number;
}

export interface HashTextResponse {
    success: boolean;
    results: Record<string, HashEntry>;
    processing_time_ms: number;
}

export interface HashFileResult {
    filename: string;
    size: string;
    extension: string;
    hashes: Record<string, HashEntry>;
}

export interface HashFilesResponse {
    success: boolean;
    results: HashFileResult[];
    processing_time_ms: number;
}

// BCrypt services
export const generateBcryptHash = async (password: string, cost: number): Promise<BcryptResult> => {
    const { data } = await axios.post<{ data: BcryptResult }>(route('tools.bcrypt.generate'), { password, cost });
    return data.data;
};

export const verifyBcryptHash = async (password: string, hash: string): Promise<BcryptVerification> => {
    const { data } = await axios.post<{ data: BcryptVerification }>(route('tools.bcrypt.verify'), { password, hash });
    return data.data;
};

// AES services
export const aesEncrypt = async (payload: { key: string; plaintext: string }): Promise<AESResult> => {
    const { data } = await axios.post<AESResult>(route('tools.aes.encrypt'), payload);
    return data;
};

export const aesDecrypt = async (payload: { key: string; ciphertext: string }): Promise<AESResult> => {
    const { data } = await axios.post<AESResult>(route('tools.aes.decrypt'), payload);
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

export const rsaEncrypt = async (payload: { publicKey: string; plaintext: string }): Promise<RSAResult> => {
    const { data } = await axios.post<RSAResult>(route('tools.rsa.encrypt'), payload);
    return data;
};

export const rsaDecrypt = async (payload: { privateKey: string; ciphertext: string }): Promise<RSAResult> => {
    const { data } = await axios.post<RSAResult>(route('tools.rsa.decrypt'), payload);
    return data;
};

// Hash services
export const hashText = async (payload: { text: string; algorithms: string[] }): Promise<HashTextResponse> => {
    const { data } = await axios.post<HashTextResponse>(route('tools.hash.text'), payload);
    return data;
};

export const hashFiles = async (files: File[], algorithms: string[]): Promise<HashFilesResponse> => {
    const formData = new FormData();
    files.forEach((file) => formData.append('files[]', file));
    algorithms.forEach((algo) => formData.append('algorithms[]', algo));

    const { data } = await axios.post<HashFilesResponse>(route('tools.hash.files'), formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
    });
    return data;
};

// Digital Signature services
export const generateDigitalSignatureKeys = async (): Promise<RSAResult> => {
    const { data } = await axios.post<RSAResult>(route('tools.ds.generate-keys'));
    return data;
};

export const signMessage = async (payload: { privateKey: string; message: string }): Promise<RSAResult> => {
    const { data } = await axios.post<RSAResult>(route('tools.ds.sign'), payload);
    return data;
};

export const verifySignature = async (payload: { publicKey: string; message: string; signature: string }): Promise<RSAResult> => {
    const { data } = await axios.post<RSAResult>(route('tools.ds.verify'), payload);
    return data;
};
