<script setup lang="ts">
import Card from '@/Components/shadcn/ui/card/Card.vue';
import CardContent from '@/Components/shadcn/ui/card/CardContent.vue';
import CardHeader from '@/Components/shadcn/ui/card/CardHeader.vue';
import HeadingSmall from '@/Components/HeadingSmall.vue';
import Icon from '@/Components/Icon.vue';

const concepts = [
   {
    title: 'What is AES?',
    content: 'AES (Advanced Encryption Standard) is a symmetric encryption algorithm adopted by the U.S. government and used worldwide. It encrypts data in fixed 128-bit blocks using keys of 128, 192, or 256 bits.'
   },
   {
    title: 'Symmetric vs Asymmetric',
    content: 'Symmetric (AES): Same key for encryption/decryption - fast and efficient. Asymmetric (RSA): Different keys - more secure for key exchange but slower. Hybrid systems use both!'
   },
   {
    title: 'Block Cipher Explained',
    content: 'AES processes data in 128-bit (16 byte) blocks. If your message is longer, it chains blocks together using modes like CBC (Cipher Block Chaining) or ECB (Electronic Codebook).'
   },
   {
    title: 'What is an IV?',
    content: 'The Initialization Vector (IV) is a random 16-byte value used in CBC mode to ensure identical plaintext encrypts to different ciphertext. Never reuse an IV with the same key!'
   },
   {
    title: 'CBC vs ECB Mode',
    content: 'ECB: Encrypts each block independently - INSECURE (reveals patterns). CBC: Chains blocks together using the IV - SECURE. Always use CBC for real security!'
   }
];

const useCases = [
   'HTTPS/TLS secure communications',
   'VPN encryption (IPsec, OpenVPN)',
   'File and disk encryption (BitLocker, FileVault)',
   'Database encryption',
   'WiFi security (WPA2, WPA3)',
   'Mobile app data protection'
];

const warnings = [
   {
    icon: 'shield-alert',
    title: 'ECB is Insecure',
    description: 'ECB mode reveals patterns in plaintext. Two identical blocks encrypt to identical ciphertext. Only use ECB for educational purposes!'
   },
   {
    icon: 'key',
    title: 'Key Size Matters',
    description: '128-bit is secure for most uses. 256-bit provides maximum security. Never use keys smaller than 128 bits.'
   },
   {
    icon: 'random',
    title: 'IV Must Be Random',
    description: 'Never reuse an IV with the same key. Always generate a fresh, cryptographically random IV for each encryption operation.'
   },
   {
    icon: 'lock',
    title: 'Keep Keys Secret',
    description: 'In symmetric encryption, anyone with the key can decrypt. Store keys securely using key management systems.'
   }
];

const steps = [
   { step: '1', title: 'Choose Key Size', desc: 'Select 128, 192, or 256 bits based on security needs' },
   { step: '2', title: 'Generate Key & IV', desc: 'Use cryptographically secure random generation' },
   { step: '3', title: 'Encrypt with CBC', desc: 'Apply AES-CBC to transform plaintext to ciphertext' },
   { step: '4', title: 'Transmit Securely', desc: 'Send ciphertext + IV (key must be shared securely)' },
   { step: '5', title: 'Decrypt', desc: 'Use same key and IV to reverse the process' }
];
</script>

<template>
   <div class="space-y-4">
     <Card class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-950/30 dark:to-indigo-950/30 border-blue-200 dark:border-blue-900">
       <CardHeader>
         <HeadingSmall icon="lock">
          About AES Encryption
         </HeadingSmall>
       </CardHeader>
       <CardContent class="space-y-3 text-sm">
         <p class="text-gray-700 dark:text-gray-300">
          AES (Advanced Encryption Standard) is the
           <strong class="text-blue-700 dark:text-blue-400">world's most widely used symmetric encryption algorithm</strong>.
          It was established by NIST in 2001 and is used to protect everything from online banking to national security.
         </p>

         <div class="rounded-lg bg-white/70 dark:bg-gray-900/50 p-3 border border-blue-200 dark:border-blue-800">
           <p class="text-xs font-medium text-gray-700 dark:text-gray-300 mb-2">Quick Comparison:</p>
           <div class="space-y-1 text-xs">
             <div class="flex justify-between">
               <span class="text-gray-600 dark:text-gray-400">AES (Symmetric):</span>
               <span class="font-medium text-gray-900 dark:text-gray-100">Fast, same key</span>
             </div>
             <div class="flex justify-between">
               <span class="text-gray-600 dark:text-gray-400">RSA (Asymmetric):</span>
               <span class="font-medium text-gray-900 dark:text-gray-100">Slow, different keys</span>
             </div>
           </div>
         </div>
       </CardContent>
     </Card>

     <Card>
       <CardHeader>
         <HeadingSmall icon="lightbulb">
          Key Concepts
         </HeadingSmall>
       </CardHeader>
       <CardContent class="space-y-3">
         <div v-for="(concept, index) in concepts" :key="index" class="space-y-1">
           <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
             {{ concept.title }}
           </p>
           <p class="text-xs text-gray-600 dark:text-gray-400">
             {{ concept.content }}
           </p>
         </div>
       </CardContent>
     </Card>

     <Card>
       <CardHeader>
         <HeadingSmall icon="briefcase">
          Real-World Use Cases
         </HeadingSmall>
       </CardHeader>
       <CardContent>
         <ul class="space-y-2">
           <li v-for="(useCase, index) in useCases" :key="index" class="flex items-start gap-2">
             <Icon name="check" class="w-4 h-4 text-green-600 dark:text-green-400 mt-0.5 flex-shrink-0" />
             <span class="text-sm text-gray-700 dark:text-gray-300">{{ useCase }}</span>
           </li>
         </ul>
       </CardContent>
     </Card>

     <Card class="bg-purple-50/50 dark:bg-purple-950/20 border-purple-200 dark:border-purple-900">
       <CardHeader>
         <HeadingSmall icon="git-branch">
          AES Encryption Flow
         </HeadingSmall>
       </CardHeader>
       <CardContent>
         <div class="space-y-3">
           <div v-for="item in steps" :key="item.step" class="flex items-start gap-3">
             <div class="flex-shrink-0 w-8 h-8 rounded-full bg-purple-100 dark:bg-purple-900/50 flex items-center justify-center font-bold text-purple-700 dark:text-purple-300 text-sm">
               {{ item.step }}
             </div>
             <div>
               <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ item.title }}</p>
               <p class="text-xs text-gray-600 dark:text-gray-400">{{ item.desc }}</p>
             </div>
           </div>
         </div>
       </CardContent>
     </Card>

     <div v-for="(warning, index) in warnings" :key="index" class="rounded-lg border border-amber-200 dark:border-amber-900 bg-amber-50/50 dark:bg-amber-950/20 p-4">
       <div class="flex items-start gap-3">
         <Icon :name="warning.icon" class="w-5 h-5 text-amber-600 dark:text-amber-400 mt-0.5 flex-shrink-0" />
         <div>
           <p class="text-sm font-medium text-amber-900 dark:text-amber-300">
             {{ warning.title }}
           </p>
           <p class="text-xs text-amber-700 dark:text-amber-400 mt-1">
             {{ warning.description }}
           </p>
         </div>
       </div>
     </div>
   </div>
</template>
