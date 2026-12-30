<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Managed Services for FOSSBilling"></p>

# HiTechCloud Managed Services for FOSSBilling: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

A FOSSBilling product type that delivers HiTechCloud Managed Services on activation.

Download: [PowerPoint](hitechcloud-fossbilling-services-en.pptx) · [PDF](hitechcloud-fossbilling-services-en.pdf)

## Kubernetes, databases, CDN and IPs in your catalog

| Before | With this project |
| --- | --- |
| Managed services are quoted and opened by hand, one at a time | Activation places the order and pays it from your credit |
| A failed payment can turn into a second order | A retry pays the open invoice again, it never orders twice |
| Customers cannot see which service the invoice pays for | The client area shows live data of the service from the User API |

## What the FOSSBilling module does

<img src="images/features-en.png" alt="Order on activation; Instance status; Renewal; Product import; Explicit suspension; Cancel and delete">

## From paid invoice to a managed service

<img src="images/flow-en.png" alt="Order activated → Order sent → Credit payment → Service opened">

## Inside the FOSSBilling module

| Part | What it does |
| --- | --- |
| Service.php | Product type class, built on BaseService of the core |
| Api/Admin.php | Test connection, product import, service info, actions, change package |
| Api/Client.php | Service info and actions; a client reaches only their own orders |
| templates/ | Twig pages for settings, product configuration, admin and client areas |
| manifest.json | Extension name, version and requirements |

## Install on FOSSBilling

1. Extract the release zip into modules/
2. Activate HiTechCloud Managed & Network Services in Extensions
3. Set OTE sandbox, token and markup, then Test connection
4. Import products, review them and enable what you sell

```bash
cd /path/to/fossbilling
unzip hitechcloud-fossbilling-services-vX.Y.Z.zip \
  -d modules/

# Admin > Extensions > activate
#   HiTechCloud Managed & Network Services
# module settings: OTE sandbox, token, markup
# Test connection, then Import products
```

## Check these before you sell

- **Not installed in FOSSBilling yet.** Its API calls ran on OTE. The Cloud Server module, generated from the same core, was tested on FOSSBilling 0.8.9
- **Requirements.** FOSSBilling 0.8.x, PHP 8.3+, a HiTechCloud account with a personal token and enough credit
- **Package change through the API.** FOSSBilling has no upgrade hook: call the admin API method change_package of this module
- **No suspend in the API.** The HiTechCloud service keeps running and stays billed to you, even when FOSSBilling shows it as suspended

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-fossbilling-services-en.pdf)
