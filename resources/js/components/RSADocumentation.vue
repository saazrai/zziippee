<template>
  <Card class="h-fit">
    <CardHeader class="pb-4">
      <CardTitle class="flex items-center gap-2">
        <Icon name="book-open" class="w-5 h-5 text-blue-600 dark:text-blue-400" />
         RSA Encryption
      </CardTitle>
      <CardDescription>
        Learn how RSA works
      </CardDescription>
    </CardHeader>

     <CardContent class="space-y-6 text-sm">
       <!-- What is RSA? -->
       <div class="space-y-2">
         <div class="flex items-center gap-2">
           <Badge variant="secondary">1</Badge>
           <h3 class="font-semibold text-gray-900 dark:text-white">What is RSA?</h3>
         </div>
         <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
          RSA (Rivest-Shamir-Adleman) is one of the first
          <strong>public-key cryptosystems</strong>. It's widely used for secure data transmission and is the foundation of HTTPS/SSL.
         </p>
         <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
          Unlike symmetric encryption (where the same key encrypts and decrypts), RSA uses a
          <strong>key pair</strong>: a public key for encryption and a private key for decryption.
         </p>
       </div>

       <Separator />

       <!-- Public vs Private Key -->
       <div class="space-y-3">
         <div class="flex items-center gap-2">
           <Badge variant="secondary">2</Badge>
           <h3 class="font-semibold text-gray-900 dark:text-white">Public vs Private Key</h3>
         </div>

         <!-- Public Key Card -->
         <div class="rounded-lg border border-blue-200 dark:border-blue-900 bg-blue-50 dark:bg-blue-900/20 p-4">
           <div class="flex items-center gap-2 mb-2">
             <Icon name="lock" class="w-4 h-4 text-blue-600 dark:text-blue-400" />
             <span class="font-medium text-blue-900 dark:text-blue-300">Public Key</span>
           </div>
           <p class="text-xs text-blue-800 dark:text-blue-400 leading-relaxed">
            <strong>Who can have it:</strong> Anyone<br />
            <strong>What it does:</strong> Encrypts messages<br />
            <strong>Analogy:</strong> Like a public mailbox - anyone can drop a letter in, but only the owner can open it
           </p>
         </div>

         <!-- Private Key Card -->
         <div class="rounded-lg border border-red-200 dark:border-red-900 bg-red-50 dark:bg-red-900/20 p-4">
           <div class="flex items-center gap-2 mb-2">
             <Icon name="shield" class="w-4 h-4 text-red-600 dark:text-red-400" />
             <span class="font-medium text-red-900 dark:text-red-300">Private Key</span>
           </div>
           <p class="text-xs text-red-800 dark:text-red-400 leading-relaxed">
            <strong>Who can have it:</strong> Only the key owner<br />
            <strong>What it does:</strong> Decrypts messages<br />
            <strong>Analogy:</strong> Like the mailbox key - only the owner can access the contents
           </p>
         </div>
       </div>

       <Separator />

       <!-- Encryption/Decryption Flow -->
       <div class="space-y-3">
         <div class="flex items-center gap-2">
           <Badge variant="secondary">3</Badge>
           <h3 class="font-semibold text-gray-900 dark:text-white">How Encryption Works</h3>
         </div>

         <div class="space-y-2">
           <!-- Step 1 -->
           <div class="flex items-start gap-3">
             <div class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xs font-bold">
              1
             </div>
             <div>
               <p class="font-medium text-gray-800 dark:text-gray-200">
                Alice gets Bob's public key
               </p>
               <p class="text-xs text-gray-600 dark:text-gray-400">
                Alice obtains Bob's public key (can be shared openly)
               </p>
             </div>
           </div>

           <!-- Step 2 -->
           <div class="flex items-start gap-3">
             <div class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xs font-bold">
              2
             </div>
             <div>
               <p class="font-medium text-gray-800 dark:text-gray-200">
                Alice encrypts with Bob's public key
               </p>
               <p class="text-xs text-gray-600 dark:text-gray-400">
                The message becomes ciphertext that only Bob can read
               </p>
             </div>
           </div>

           <!-- Step 3 -->
           <div class="flex items-start gap-3">
             <div class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xs font-bold">
              3
             </div>
             <div>
               <p class="font-medium text-gray-800 dark:text-gray-200">
                Bob decrypts with his private key
               </p>
               <p class="text-xs text-gray-600 dark:text-gray-400">
                Only Bob can decrypt because only he has his private key
               </p>
             </div>
           </div>
         </div>
       </div>

       <Separator />

       <!-- Real-World Use Cases -->
       <div class="space-y-3">
         <div class="flex items-center gap-2">
           <Badge variant="secondary">4</Badge>
           <h3 class="font-semibold text-gray-900 dark:text-white">Real-World Uses</h3>
         </div>

         <ul class="space-y-2">
           <li class="flex items-start gap-2">
             <Icon name="globe" class="w-4 h-4 text-green-600 dark:text-green-400 mt-0.5" />
             <div>
               <span class="font-medium text-gray-800 dark:text-gray-200">HTTPS/SSL/TLS</span>
               <p class="text-xs text-gray-600 dark:text-gray-400">
                RSA establishes secure connections between browsers and websites (the padlock icon you see)
               </p>
             </div>
           </li>

           <li class="flex items-start gap-2">
             <Icon name="mail" class="w-4 h-4 text-green-600 dark:text-green-400 mt-0.5" />
             <div>
               <span class="font-medium text-gray-800 dark:text-gray-200">Email Encryption (PGP/GPG)</span>
               <p class="text-xs text-gray-600 dark:text-gray-400">
                Encrypting email messages so only the recipient can read them
               </p>
             </div>
           </li>

           <li class="flex items-start gap-2">
             <Icon name="file-text" class="w-4 h-4 text-green-600 dark:text-green-400 mt-0.5" />
             <div>
               <span class="font-medium text-gray-800 dark:text-gray-200">Digital Signatures</span>
               <p class="text-xs text-gray-600 dark:text-gray-400">
                Verifying that documents or software haven't been tampered with
               </p>
             </div>
           </li>

           <li class="flex items-start gap-2">
             <Icon name="wifi" class="w-4 h-4 text-green-600 dark:text-green-400 mt-0.5" />
             <div>
               <span class="font-medium text-gray-800 dark:text-gray-200">SSH (Secure Shell)</span>
               <p class="text-xs text-gray-600 dark:text-gray-400">
                Secure remote login and file transfer to servers
               </p>
             </div>
           </li>

           <li class="flex items-start gap-2">
             <Icon name="credit-card" class="w-4 h-4 text-green-600 dark:text-green-400 mt-0.5" />
             <div>
               <span class="font-medium text-gray-800 dark:text-gray-200">Payment Systems</span>
               <p class="text-xs text-gray-600 dark:text-gray-400">
                Securing credit card transactions and financial communications
               </p>
             </div>
           </li>
         </ul>
       </div>

       <Separator />

       <!-- Key Size Info -->
       <div class="space-y-2">
         <div class="flex items-center gap-2">
           <Badge variant="secondary">5</Badge>
           <h3 class="font-semibold text-gray-900 dark:text-white">Key Size</h3>
         </div>
         <div class="rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
           <table class="w-full text-xs">
             <thead class="bg-gray-50 dark:bg-gray-800">
               <tr>
                 <th class="px-3 py-2 text-left font-medium text-gray-700 dark:text-gray-300">Size</th>
                 <th class="px-3 py-2 text-left font-medium text-gray-700 dark:text-gray-300">Security Level</th>
                 <th class="px-3 py-2 text-left font-medium text-gray-700 dark:text-gray-300">Use Case</th>
               </tr>
             </thead>
             <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
               <tr>
                 <td class="px-3 py-2 text-blue-600 dark:text-blue-400 font-medium">1024 bits</td>
                 <td class="px-3 py-2 text-yellow-600 dark:text-yellow-400">Weak</td>
                 <td class="px-3 py-2 text-gray-600 dark:text-gray-400">Legacy systems only</td>
               </tr>
               <tr class="bg-blue-50/50 dark:bg-blue-900/10">
                 <td class="px-3 py-2 text-blue-600 dark:text-blue-400 font-medium">2048 bits</td>
                 <td class="px-3 py-2 text-green-600 dark:text-green-400">Strong</td>
                 <td class="px-3 py-2 text-gray-600 dark:text-gray-400">Recommended default</td>
               </tr>
               <tr>
                 <td class="px-3 py-2 text-blue-600 dark:text-blue-400 font-medium">4096 bits</td>
                 <td class="px-3 py-2 text-green-600 dark:text-green-400">Very Strong</td>
                 <td class="px-3 py-2 text-gray-600 dark:text-gray-400">Maximum security</td>
               </tr>
             </tbody>
           </table>
         </div>
         <p class="text-xs text-gray-500 dark:text-gray-400">
          <Icon name="info" class="w-3 h-3 inline mr-1" />
          RSA key size determines how difficult it is to break the encryption. Larger = more secure but slower.
         </p>
       </div>

       <Separator />

       <!-- Educational Note -->
       <div class="rounded-lg border border-blue-200 dark:border-blue-900 bg-blue-50 dark:bg-blue-900/20 p-4">
         <div class="flex items-start gap-2">
           <Icon name="lightbulb" class="w-4 h-4 text-blue-600 dark:text-blue-400 mt-0.5" />
           <div>
             <h4 class="font-medium text-blue-900 dark:text-blue-300 text-sm">
              Did You Know?
             </h4>
             <p class="text-xs text-blue-800 dark:text-blue-400 mt-1">
              RSA was named after its creators: Ron Rivest, Adi Shamir, and Leonard Adleman, who published it in 1977. RSA is still one of the most important cryptographic algorithms in use today!
             </p>
           </div>
         </div>
       </div>
     </CardContent>
   </Card>
</template>

<script setup lang="ts">
import Card from '@/components/shadcn/ui/card/Card.vue';
import CardHeader from '@/components/shadcn/ui/card/CardHeader.vue';
import CardTitle from '@/components/shadcn/ui/card/CardTitle.vue';
import CardDescription from '@/components/shadcn/ui/card/CardDescription.vue';
import CardContent from '@/components/shadcn/ui/card/CardContent.vue';
import Separator from '@/components/shadcn/ui/separator/Separator.vue';
import Badge from '@/components/shadcn/ui/badge/Badge.vue';
import Icon from '@/components/Icon.vue';
</script>
