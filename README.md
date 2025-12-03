# Zafiyetli PHP + SQLite Uygulaması

Bu proje, **eğitim amacıyla hazırlanmış**, *kasıtlı olarak zafiyet içeren* basit bir PHP + SQLite web uygulamasıdır. İçerisinde XSS, SQL Injection, IDOR ve Broken Authentication gibi temel güvenlik açıkları bulunur.

---

## Amaç

Web uygulama güvenliği konularını öğrenmek veya eğitimlerde göstermek için basit ve anlaşılır bir ortam sağlamak.

---

## Gereksinimler

* Docker
* Docker Compose

---

## Kurulum ve Çalıştırma

Projenin kaynak kodunu GitHub’dan klonlayın ve klasöre girin:

```bash
git clone https://github.com/mrFurkann/VulnWeb.git
cd bilet-satin-alma
```

Docker Compose ile başlatın:

```bash
docker-compose up --build
```

---

## Siteye Erişim

Tarayıcıdan açın:

```
http://localhost:5000
```

---

## Uyarı

Bu uygulama **bilerek zafiyetli** olarak hazırlanmıştır. Sadece izole eğitim/lab ortamında kullanılmalıdır. Gerçek sunucularda veya internet erişimi olan ortamlarda çalıştırmayın. Yanlış kullanımdan doğan sorumluluk kullanıcıya aittir.
