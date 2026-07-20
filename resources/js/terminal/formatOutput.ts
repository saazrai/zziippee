export function formatRealisticPing(host: string, ip: string): string {
    const times = ['0.042', '0.051', '0.048', '0.045'];
    const lines = [
        `PING ${host} (${ip}) 56(84) bytes of data.`,
        ...times.map((t, i) => `64 bytes from ${ip} (${host}): icmp_seq=${i + 1} ttl=64 time=${t} ms`),
        '',
        `--- ${host} ping statistics ---`,
        `4 packets transmitted, 4 received, 0% packet loss, time 3005ms`,
        `rtt min/avg/max/mdev = 0.042/0.046/0.051/0.003 ms`,
    ];
    return lines.join('\n');
}

export function formatGenericNmapScan(host: string, ip: string): string {
    return [
        'Starting Nmap 7.94 ( https://nmap.org )',
        `Nmap scan report for ${host} (${ip})`,
        'Host is up (0.00035s latency).',
        '',
        'PORT     STATE SERVICE',
        '22/tcp   open  ssh',
        '',
        'Nmap done: 1 IP address (1 host up) scanned in 0.12 seconds',
    ].join('\n');
}

export const DEFAULT_IFCONFIG = `eth0: flags=4163<UP,BROADCAST,RUNNING,MULTICAST>  mtu 1500
        inet 192.168.1.5  netmask 255.255.255.0  broadcast 192.168.1.255
        ether 08:00:27:aa:bb:cc  txqueuelen 1000  (Ethernet)
lo: flags=73<UP,LOOPBACK,RUNNING>  mtu 65536
        inet 127.0.0.1  netmask 255.0.0.0`;
