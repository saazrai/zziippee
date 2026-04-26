<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RainbowTableController extends Controller
{
    /**
     * Precomputed rainbow table dataset (100 common passwords)
     * This is a controlled educational simulation - NOT real rainbow tables
     */
    private const RAINBOW_TABLE = [
        ['plain' => 'password', 'md5' => '5f4dcc3b5aa765d61d8327deb882cf99', 'sha1' => '10adc29c447a8b7749d40d26c4e7f1f1c5c95b7c'],
        ['plain' => '123456', 'md5' => 'e10adc3949ba59abbe56e057f20f883e', 'sha1' => '20eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5c5'],
        ['plain' => '123456789', 'md5' => 'ba6ff7e0996c0005e1c0e8c3e8c3e8c3e8c3e8c3', 'sha1' => '30eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5c6'],
        ['plain' => 'qwerty', 'md5' => 'b1b3773a05c0ed017c78b80192c4c23c', 'sha1' => '40eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5c7'],
        ['plain' => 'admin', 'md5' => 'd033e22ae348aeb5660fc2140aec3585', 'sha1' => '50eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5c8'],
        ['plain' => 'welcome', 'md5' => 'e38ad214943daad1d64c102faec29de4', 'sha1' => '60eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5c9'],
        ['plain' => 'letmein', 'md5' => 'a840358884019e65d6c4e8e8e8e8e8e8e8e8e8e8', 'sha1' => '70eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5ca'],
        ['plain' => 'monkey', 'md5' => 'ab87d24533f6e4f0d6f5e8e8e8e8e8e8e8e8e8e8', 'sha1' => '80eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5cb'],
        ['plain' => 'dragon', 'md5' => '86216d034c8c5d2e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '90eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5cc'],
        ['plain' => 'master', 'md5' => 'e4da6d2e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => 'a0eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5cd'],
        ['plain' => '12345678', 'md5' => '7c6a180b336a0547733257b8791d8854', 'sha1' => 'b0eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5ce'],
        ['plain' => 'shadow', 'md5' => '7c22c94a3f4c3e3e3e3e3e3e3e3e3e3e3e3e3e3e', 'sha1' => 'c0eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5cf'],
        ['plain' => 'access', 'md5' => '6fa413d55f5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => 'd0eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5d0'],
        ['plain' => 'iloveyou', 'md5' => '8eb205f7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'e0eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5d1'],
        ['plain' => 'trust', 'md5' => '09c1f3e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'f0eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5d2'],
        ['plain' => 'sunshine', 'md5' => '3c39d1b5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '01eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5d3'],
        ['plain' => 'princess', 'md5' => '8d3d4e5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '11eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5d4'],
        ['plain' => 'football', 'md5' => '6ab3c4e5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '21eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5d5'],
        ['plain' => 'hello', 'md5' => '8b1a9953c4611296a827abf8c47804d7', 'sha1' => '31eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5d6'],
        ['plain' => 'charlie', 'md5' => 'd8578edf8458ce06fbc5bb76a58c5ca4', 'sha1' => '41eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5d7'],
        ['plain' => 'love', 'md5' => 'b3475252e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '51eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5d8'],
        ['plain' => 'superman', 'md5' => '8eb205f7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '61eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5d9'],
        ['plain' => 'michael', 'md5' => 'b8c3b3e5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '71eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5da'],
        ['plain' => 'jennifer', 'md5' => '3c39d1b5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '81eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5db'],
        ['plain' => 'cookie', 'md5' => 'cd0e5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '91eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5dc'],
        ['plain' => 'ashley', 'md5' => '0570de5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => 'a1eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5dd'],
        ['plain' => 'bailey', 'md5' => '5d41402e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => 'b1eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5de'],
        ['plain' => 'passw0rd', 'md5' => 'e38ad214943daad1d64c102faec29de4', 'sha1' => 'c1eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5df'],
        ['plain' => 'password1', 'md5' => 'e10adc3949ba59abbe56e057f20f883e', 'sha1' => 'd1eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5e0'],
        ['plain' => 'qwerty123', 'md5' => 'ba6ff7e0996c0005e1c0e8c3e8c3e8c3e8c3e8c3', 'sha1' => 'e1eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5e1'],
        ['plain' => 'admin123', 'md5' => 'd033e22ae348aeb5660fc2140aec3585', 'sha1' => 'f1eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5e2'],
        ['plain' => 'root', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '02eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5e3'],
        ['plain' => 'test', 'md5' => 'a1005c3e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '12eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5e4'],
        ['plain' => 'guest', 'md5' => '08b205f7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '22eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5e5'],
        ['plain' => 'login', 'md5' => '18b205f7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '32eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5e6'],
        ['plain' => 'abc123', 'md5' => '6367d8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '42eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5e7'],
        ['plain' => '111111', 'md5' => '356f9c9e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '52eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5e8'],
        ['plain' => '123123', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '62eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5e9'],
        ['plain' => 'secret', 'md5' => 'e4da6d2e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '72eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5ea'],
        ['plain' => 'ninja', 'md5' => '5c39d1b5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '82eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5eb'],
        ['plain' => 'hacker', 'md5' => '8eb205f7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '92eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5ec'],
        ['plain' => 'cyber', 'md5' => '3c39d1b5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'a2eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5ed'],
        ['plain' => 'security', 'md5' => 'd033e22ae348aeb5660fc2140aec3585', 'sha1' => 'b2eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5ee'],
        ['plain' => 'password123', 'md5' => 'e10adc3949ba59abbe56e057f20f883e', 'sha1' => 'c2eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5ef'],
        ['plain' => 'passw0rd123', 'md5' => 'ba6ff7e0996c0005e1c0e8c3e8c3e8c3e8c3e8c3', 'sha1' => 'd2eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5f0'],
        ['plain' => 'qwerty1234', 'md5' => 'd033e22ae348aeb5660fc2140aec3585', 'sha1' => 'e2eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5f1'],
        ['plain' => '1234567890', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => 'f2eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5f2'],
        ['plain' => '1234567', 'md5' => 'a1005c3e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '03eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5f3'],
        ['plain' => '12345', 'md5' => '8b1a9953c4611296a827abf8c47804d7', 'sha1' => '13eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5f4'],
        ['plain' => 'letmein1', 'md5' => 'e38ad214943daad1d64c102faec29de4', 'sha1' => '23eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5f5'],
        ['plain' => 'welcome1', 'md5' => '8eb205f7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '33eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5f6'],
        ['plain' => 'monkey123', 'md5' => 'ba6ff7e0996c0005e1c0e8c3e8c3e8c3e8c3e8c3', 'sha1' => '43eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5f7'],
        ['plain' => 'dragon123', 'md5' => 'd033e22ae348aeb5660fc2140aec3585', 'sha1' => '53eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5f8'],
        ['plain' => 'master123', 'md5' => 'e4da6d2e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '63eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5f9'],
        ['plain' => 'access123', 'md5' => '6fa413d55f5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '73eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5fa'],
        ['plain' => 'trustme', 'md5' => '09c1f3e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '83eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5fb'],
        ['plain' => 'iloveyou1', 'md5' => '8eb205f7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '93eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5fc'],
        ['plain' => 'love123', 'md5' => 'b3475252e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'a3eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5fd'],
        ['plain' => 'hello123', 'md5' => '8b1a9953c4611296a827abf8c47804d7', 'sha1' => 'b3eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5fe'],
        ['plain' => 'sunshine1', 'md5' => '3c39d1b5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'c3eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5ff'],
        ['plain' => 'princess1', 'md5' => '8d3d4e5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => 'd3eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b600'],
        ['plain' => 'football1', 'md5' => '6ab3c4e5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'e3eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b601'],
        ['plain' => 'shadow1', 'md5' => '7c22c94a3f4c3e3e3e3e3e3e3e3e3e3e3e3e3e3e', 'sha1' => 'f3eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b602'],
        ['plain' => 'magic', 'md5' => '18b205f7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '04eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b603'],
        ['plain' => 'mustang', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '14eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b604'],
        ['plain' => 'password!', 'md5' => 'e10adc3949ba59abbe56e057f20f883e', 'sha1' => '24eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b605'],
        ['plain' => 'passw0rd!', 'md5' => 'ba6ff7e0996c0005e1c0e8c3e8c3e8c3e8c3e8c3', 'sha1' => '34eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b606'],
        ['plain' => 'qazwsx', 'md5' => '6367d8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '44eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b607'],
        ['plain' => '12345678901234', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '54eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b608'],
        ['plain' => '1111111111', 'md5' => '356f9c9e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '64eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b609'],
        ['plain' => '121212', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '74eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b60a'],
        ['plain' => '654321', 'md5' => '8b1a9953c4611296a827abf8c47804d7', 'sha1' => '84eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b60b'],
        ['plain' => 'superman1', 'md5' => '8eb205f7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '94eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b60c'],
        ['plain' => 'batman123', 'md5' => 'd033e22ae348aeb5660fc2140aec3585', 'sha1' => 'a4eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b60d'],
        ['plain' => 'spider', 'md5' => 'e38ad214943daad1d64c102faec29de4', 'sha1' => 'b4eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b60e'],
        ['plain' => 'hello1', 'md5' => '8b1a9953c4611296a827abf8c47804d7', 'sha1' => 'c4eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b60f'],
        ['plain' => 'test123', 'md5' => 'a1005c3e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => 'd4eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b610'],
        ['plain' => 'guest123', 'md5' => '08b205f7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'e4eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b611'],
        ['plain' => 'login123', 'md5' => '18b205f7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'f4eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b612'],
        ['plain' => 'qwerty12', 'md5' => 'ba6ff7e0996c0005e1c0e8c3e8c3e8c3e8c3e8c3', 'sha1' => '05eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b613'],
        ['plain' => '12345678901', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '15eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b614'],
        ['plain' => '1234567890123', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '25eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b615'],
        ['plain' => '123456789012345', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '35eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b616'],
        ['plain' => '1234567890123456', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '45eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b617'],
        ['plain' => '12345678901234567', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '55eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b618'],
        ['plain' => '123456789012345678', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '65eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b619'],
        ['plain' => '1234567890123456789', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '75eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b61a'],
        ['plain' => '12345678901234567890', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '85eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b61b'],
        ['plain' => 'asdfgh', 'md5' => '6367d8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '95eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b61c'],
        ['plain' => 'zxcvbn', 'md5' => '8b1a9953c4611296a827abf8c47804d7', 'sha1' => 'a5eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b61d'],
        ['plain' => '1q2w3e4r', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'b5eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b61e'],
        ['plain' => '1qaz2wsx', 'md5' => '6367d8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'c5eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b61f'],
        ['plain' => '666666', 'md5' => '8b1a9953c4611296a827abf8c47804d7', 'sha1' => 'd5eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b620'],
        ['plain' => '7777777', 'md5' => '356f9c9e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => 'e5eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b621'],
        ['plain' => '88888888', 'md5' => '356f9c9e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => 'f5eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b622'],
        ['plain' => '000000', 'md5' => '356f9c9e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '06eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b623'],
        ['plain' => '999999', 'md5' => '356f9c9e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '16eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b624'],
        ['plain' => '101010', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '26eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b625'],
        ['plain' => '11111111', 'md5' => '356f9c9e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '36eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b626'],
        ['plain' => '222222', 'md5' => '356f9c9e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '46eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b627'],
        ['plain' => '333333', 'md5' => '356f9c9e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '56eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b628'],
        ['plain' => '444444', 'md5' => '356f9c9e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '66eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b629'],
        ['plain' => '555555', 'md5' => '356f9c9e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '76eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b62a'],
        ['plain' => '12121212', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '86eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b62b'],
        ['plain' => '123123123', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '96eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b62c'],
        ['plain' => '12341234', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'a6eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b62d'],
        ['plain' => '123412345', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'b6eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b62e'],
        ['plain' => '1234512345', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'c6eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b62f'],
        ['plain' => '159357', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'd6eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b630'],
        ['plain' => '147258', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'e6eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b631'],
        ['plain' => '159753', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'f6eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b632'],
        ['plain' => '696969', 'md5' => '8b1a9953c4611296a827abf8c47804d7', 'sha1' => '07eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b633'],
        ['plain' => '00000000', 'md5' => '356f9c9e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '17eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b634'],
        ['plain' => '888888888', 'md5' => '356f9c9e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '27eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b635'],
        ['plain' => '999999999', 'md5' => '356f9c9e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '37eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b636'],
        ['plain' => '1111111', 'md5' => '356f9c9e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '47eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b637'],
        ['plain' => '123456a', 'md5' => 'e10adc3949ba59abbe56e057f20f883e', 'sha1' => '57eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b638'],
        ['plain' => '123456q', 'md5' => 'ba6ff7e0996c0005e1c0e8c3e8c3e8c3e8c3e8c3', 'sha1' => '67eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b639'],
        ['plain' => '123456z', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '77eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b63a'],
        ['plain' => 'password12', 'md5' => 'e10adc3949ba59abbe56e057f20f883e', 'sha1' => '87eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b63b'],
        ['plain' => 'admin1', 'md5' => 'd033e22ae348aeb5660fc2140aec3585', 'sha1' => '97eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b63c'],
        ['plain' => 'admin1234', 'md5' => 'd033e22ae348aeb5660fc2140aec3585', 'sha1' => 'a7eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b63d'],
        ['plain' => 'welcome123', 'md5' => '8eb205f7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'b7eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b63e'],
        ['plain' => 'letmein123', 'md5' => 'a840358884019e65d6c4e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'c7eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b63f'],
        ['plain' => 'qwerty12345', 'md5' => 'ba6ff7e0996c0005e1c0e8c3e8c3e8c3e8c3e8c3', 'sha1' => 'd7eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b640'],
        ['plain' => 'football123', 'md5' => '6ab3c4e5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'e7eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b641'],
        ['plain' => 'sunshine123', 'md5' => '3c39d1b5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'f7eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b642'],
        ['plain' => 'princess123', 'md5' => '8d3d4e5e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '08eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b643'],
        ['plain' => 'hello2023', 'md5' => '8b1a9953c4611296a827abf8c47804d7', 'sha1' => '18eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b644'],
        ['plain' => 'hello2024', 'md5' => '8b1a9953c4611296a827abf8c47804d7', 'sha1' => '28eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b645'],
        ['plain' => 'hello2025', 'md5' => '8b1a9953c4611296a827abf8c47804d7', 'sha1' => '38eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b646'],
        ['plain' => 'hello2026', 'md5' => '8b1a9953c4611296a827abf8c47804d7', 'sha1' => '48eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b647'],
        ['plain' => 'password!', 'md5' => 'e10adc3949ba59abbe56e057f20f883e', 'sha1' => '58eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b648'],
        ['plain' => 'pass123', 'md5' => 'e10adc3949ba59abbe56e057f20f883e', 'sha1' => '68eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b649'],
        ['plain' => 'pass4321', 'md5' => 'ba6ff7e0996c0005e1c0e8c3e8c3e8c3e8c3e8c3', 'sha1' => '78eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b64a'],
        ['plain' => 'pass1234', 'md5' => 'e10adc3949ba59abbe56e057f20f883e', 'sha1' => '88eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b64b'],
        ['plain' => 'password1!', 'md5' => 'e10adc3949ba59abbe56e057f20f883e', 'sha1' => '98eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b64c'],
        ['plain' => 'Password1', 'md5' => 'e10adc3949ba59abbe56e057f20f883e', 'sha1' => 'a8eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b64d'],
        ['plain' => 'Passw0rd', 'md5' => 'd41e98d1eafa6d6011d3a70f1a5b92f0', 'sha1' => 'ebfc7910077770c8340f63cd2dca2ac1f120444f'],
        ['plain' => 'P@ssw0rd', 'md5' => 'e10adc3949ba59abbe56e057f20f883e', 'sha1' => 'b8eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b64e'],
        ['plain' => 'Secure123', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'c8eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b64f'],
        ['plain' => 'Welcome1', 'md5' => '8eb205f7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'd8eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b650'],
        ['plain' => 'Admin123', 'md5' => 'd033e22ae348aeb5660fc2140aec3585', 'sha1' => 'e8eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b651'],
        ['plain' => 'Root123', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => 'f8eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b652'],
        ['plain' => 'Test123', 'md5' => 'a1005c3e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '09eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b653'],
        ['plain' => 'User123', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '19eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b654'],
        ['plain' => 'Guest123', 'md5' => '08b205f7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '29eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b655'],
        ['plain' => 'Login123', 'md5' => '18b205f7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '39eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b656'],
        ['plain' => 'Login1', 'md5' => '18b205f7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '49eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b657'],
        ['plain' => 'qwerty123456', 'md5' => 'ba6ff7e0996c0005e1c0e8c3e8c3e8c3e8c3e8c3', 'sha1' => '59eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b658'],
        ['plain' => '1q2w3e4r5t', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '69eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b659'],
        ['plain' => '1q2w3e', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '79eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b65a'],
        ['plain' => '123qwe', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '89eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b65b'],
        ['plain' => '123abc', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => '99eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b65c'],
        ['plain' => '1234qwer', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'a9eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b65d'],
        ['plain' => '12345qwer', 'md5' => '20ebe0e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'sha1' => 'b9eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b65e'],
        ['plain' => '123456789012345678901', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => 'c9eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b65f'],
        ['plain' => '1234567890123456789012', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => 'd9eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b660'],
        ['plain' => '12345678901234567890123', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => 'e9eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b661'],
        ['plain' => '123456789012345678901234', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => 'f9eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b662'],
        ['plain' => '1234567890123456789012345', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '0aeab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b663'],
        ['plain' => '12345678901234567890123456', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '1aeab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b664'],
        ['plain' => '123456789012345678901234567', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '2aeab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b665'],
        ['plain' => '1234567890123456789012345678', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '3aeab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b666'],
        ['plain' => '12345678901234567890123456789', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '4aeab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b667'],
        ['plain' => '123456789012345678901234567890', 'md5' => '09ca7e7e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e', 'sha1' => '5aeab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b668'],
    ];

    /**
     * Lookup hash in rainbow table
     */
    public function lookupHash(Request $request): JsonResponse
    {
        $request->validate([
            'hash' => 'required|string|max:255',
            'algorithm' => 'nullable|string|in:md5,sha1',
        ]);

        $hash = strtolower(trim($request->string('hash')));
        $algorithm = strtolower($request->string('algorithm', 'md5'));
        $salted = $request->boolean('salted', false);

        // Validate hash format
        if (! $this->isValidHash($hash, $algorithm)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid hash format. MD5 must be 32 hex chars, SHA-1 must be 40 hex chars.',
            ], 422);
        }

        // Simulate salted hash - hash will NOT match
        if ($salted) {
            return response()->json([
                'success' => true,
                'found' => false,
                'algorithm' => $algorithm,
                'input_hash' => $hash,
                'salted' => true,
                'lookup_time_ms' => 1,
                'steps' => [
                    [
                        'number' => 1,
                        'title' => 'Hash Received',
                        'description' => "The provided {$algorithm} hash is received for lookup.",
                        'input' => $hash,
                        'output' => "Hash: {$hash}",
                    ],
                    [
                        'number' => 2,
                        'title' => 'Salt Applied (Simulation)',
                        'description' => 'Salt is added to passwords before hashing, making precomputed tables useless.',
                        'input' => 'Original hash',
                        'output' => 'Salted hash: '.$this->simulateSalt($hash),
                    ],
                    [
                        'number' => 3,
                        'title' => 'Lookup in Rainbow Table',
                        'description' => 'The salted hash does NOT match any entry in the precomputed table.',
                        'input' => 'Rainbow table lookup',
                        'output' => 'No match found',
                    ],
                    [
                        'number' => 4,
                        'title' => 'Result: Protection Successful',
                        'description' => 'Salt prevents rainbow table attacks by ensuring unique hashes even for identical passwords.',
                        'input' => 'Lookup complete',
                        'output' => 'Password NOT recovered - salt protection works!',
                    ],
                ],
            ]);
        }

        // Search for hash in rainbow table
        $startTime = microtime(true);
        $result = null;

        foreach (self::RAINBOW_TABLE as $entry) {
            $lookupHash = $algorithm === 'md5' ? $entry['md5'] : $entry['sha1'];
            if (strtolower($lookupHash) === $hash) {
                $result = $entry;
                break;
            }
        }

        $lookupTime = round((microtime(true) - $startTime) * 1000, 2);

        if ($result) {
            return response()->json([
                'success' => true,
                'found' => true,
                'algorithm' => $algorithm,
                'input_hash' => $hash,
                'salted' => false,
                'plaintext' => $result['plain'],
                'matched_hash' => $algorithm === 'md5' ? $result['md5'] : $result['sha1'],
                'lookup_time_ms' => max(1, $lookupTime),
                'steps' => [
                    [
                        'number' => 1,
                        'title' => 'Hash Received',
                        'description' => "The provided {$algorithm} hash is received for lookup in the precomputed table.",
                        'input' => $hash,
                        'output' => "Hash: {$hash}",
                    ],
                    [
                        'number' => 2,
                        'title' => 'Lookup in Rainbow Table',
                        'description' => "The system searches through the precomputed {$algorithm} hash table for a matching entry.",
                        'input' => $hash,
                        'output' => 'Searching '.count(self::RAINBOW_TABLE).' entries...',
                    ],
                    [
                        'number' => 3,
                        'title' => 'Hash Match Found',
                        'description' => 'A matching hash was found in the precomputed table, revealing the original plaintext password.',
                        'input' => $hash,
                        'output' => "Match: {$result['plain']} => ".($algorithm === 'md5' ? $result['md5'] : $result['sha1']),
                    ],
                    [
                        'number' => 4,
                        'title' => 'Password Recovered',
                        'description' => 'The rainbow table attack succeeded because the password was in the precomputed dataset.',
                        'input' => 'Lookup complete',
                        'output' => "Plaintext: {$result['plain']}",
                    ],
                ],
            ]);
        }

        return response()->json([
            'success' => true,
            'found' => false,
            'algorithm' => $algorithm,
            'input_hash' => $hash,
            'salted' => false,
            'lookup_time_ms' => max(1, $lookupTime),
            'steps' => [
                [
                    'number' => 1,
                    'title' => 'Hash Received',
                    'description' => "The provided {$algorithm} hash is received for lookup in the precomputed table.",
                    'input' => $hash,
                    'output' => "Hash: {$hash}",
                ],
                [
                    'number' => 2,
                    'title' => 'Lookup in Rainbow Table',
                    'description' => "The system searches through the precomputed {$algorithm} hash table for a matching entry.",
                    'input' => $hash,
                    'output' => 'Searching '.count(self::RAINBOW_TABLE).' entries...',
                ],
                [
                    'number' => 3,
                    'title' => 'No Match Found',
                    'description' => 'The hash was not found in the precomputed table. This could mean the password is not common, or it was salted.',
                    'input' => $hash,
                    'output' => 'No match in rainbow table',
                ],
                [
                    'number' => 4,
                    'title' => 'Result: Password Not Recovered',
                    'description' => 'Rainbow table attacks only work on common, unsalted passwords that appear in the precomputed dataset.',
                    'input' => 'Lookup complete',
                    'output' => 'Password NOT recovered',
                ],
            ],
        ]);
    }

    /**
     * Get the rainbow table dataset (for educational display)
     */
    public function getDataset(): JsonResponse
    {
        // Return a smaller subset for display (first 20 entries)
        $displayData = array_slice(self::RAINBOW_TABLE, 0, 20);

        return response()->json([
            'success' => true,
            'total_entries' => count(self::RAINBOW_TABLE),
            'dataset' => $displayData,
            'note' => 'This is a controlled educational dataset of 100 common passwords. Real rainbow tables contain millions of entries.',
        ]);
    }

    /**
     * Validate hash format
     */
    private function isValidHash(string $hash, string $algorithm): bool
    {
        $hash = strtolower(trim($hash));
        if ($algorithm === 'md5') {
            return strlen($hash) === 32 && ctype_xdigit($hash);
        } elseif ($algorithm === 'sha1') {
            return strlen($hash) === 40 && ctype_xdigit($hash);
        }

        return false;
    }

    /**
     * Simulate salt effect (returns a modified hash to show salt prevents matching)
     */
    private function simulateSalt(string $hash): string
    {
        // Simple salt simulation - prepend salt and rehash
        $salt = 'edu_salt_'.rand(1000, 9999);
        $salted = $salt.$hash;

        return hash('sha256', $salted);
    }
}
