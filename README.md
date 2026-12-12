# BODAMAJEST Fabrication and Construction: website

The website for BODAMAJEST Fabrication and Construction, Lusaka, Zambia. It's hosted for free on GitHub Pages.

Every time you change something in this repository, GitHub rebuilds the website and publishes it. This takes about 1–2 minutes, and you can watch it on the **Actions** tab.

## What's where

| Folder or file | What it is |
|---|---|
| `settings.php` | Business details: name, phone numbers, WhatsApp, address, hours, social links, About text, services |
| `projects/` | One folder per project, holding its photos and a `project.txt` |
| `assets/` | Design (CSS), scripts and the icon |
| `build/` | The program and page templates that turn everything into the website. You don't need to touch these. |

## Change the business details

1. Open `settings.php` on GitHub and click the **pencil** icon (Edit).
2. Change the text between the quotes `' '`. Leave the quotes and the commas at the line ends exactly as they are.
3. Click **Commit changes…**, then **Commit changes**.

If a change breaks the file, the **Actions** tab shows a red ❌ and the old website stays online. Undo your change and try again.

## Add a project

1. Go to the `projects` folder and click **Add file → Upload files**.
2. Drag in your photos. Then, at the top where the file path is shown, type a new folder name **before** the files, for example `20-black-security-gate/`.
   - The number sets the order on the website. Use the next free number.
   - Use lowercase words joined by `-`. This becomes the page address.
3. In the same folder, add a file called `project.txt` (**Add file → Create new file**) and copy this into it:

   ```
   Title: Black Security Gate
   Category: Gates & security
   Tags: Gates, Steel, Security
   Year: 2026
   Featured: no
   Photo 1: Black steel sliding gate in front of a house
   Photo 2: Close-up of the gate lock and frame

   Summary:
   One or two sentences about the job.

   Description:
   More details. Leave an empty line between paragraphs.
   ```

4. Click **Commit changes**. The project appears on the website about a minute later.

Notes:
- The **first photo**, in file-name order, is the cover. Name the photos `1.jpg`, `2.jpg`, `3.jpg`… to control the order.
- `Photo 1:`, `Photo 2:` and so on describe each photo for blind visitors and Google. Say what's in the picture.
- `Featured: yes` puts the project on the home page and at the front of the slideshow.
- `Year:` can be left empty.
- Big phone photos are fine. They're shrunk automatically, and hidden location data is removed.

## Hide or remove a project

- **Hide it** by adding the line `Hidden: yes` to its `project.txt`.
- **Remove it** by deleting its folder: open a file in the folder, click **…**, then **Delete file**, and repeat until the folder is empty.

## Bookings and messages

GitHub Pages can't store anything, so the **Book us** and **Contact** forms don't save to the website. They open WhatsApp on the visitor's phone with their request written out, sent to the WhatsApp number in `settings.php`. The visitor presses send, and the request arrives in your WhatsApp.

## Use your own domain (optional)

1. Buy a domain, e.g. `bodamajest.com` or `bodamajest.co.zm`.
2. In this repository, go to **Settings → Pages → Custom domain**, type the domain and click **Save**.
3. At your domain registrar, add the DNS records GitHub shows you.
4. Once it works, tick **Enforce HTTPS**.

## Try it on your own computer (optional)

This needs PHP 8.1 or newer.

```
php build/build.php
php -S localhost:8000 -t _site
```

Then open http://localhost:8000.
