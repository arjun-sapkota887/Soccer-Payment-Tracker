I made the A3 folder locally and used VS Code to write my files. I transferred them to peicloud using scp, then committed and pushed changes to GitHub from the server.

Files:
- index.html: homepage and links to all pages (lines 16-22).
- games.dat stores GameID,date,fee. payments.dat stores GameID,playerName,amountPaid. Both are text files read by PHP.

addgame.php:
- Lines 41-53 use a POST form for game date and fee. Lines 63-79 use isset() and preg_match() to check the inputs.
- Lines 86-103 read games.dat, use preg_match() to get old IDs and find the highest one. I add 1 for the next Game ID.
- Lines 105-109 append the new record using fopen(), fwrite() and fclose().
- Lines 2-6 and 80-119 use a session flag so refreshing a submitted form does not save the game twice. The Add Another Game link (55-59) resets it through a new page request.

games.php:
- Lines 43-60 read games.dat one line at a time with fgets() and feof(). preg_match() separates the ID, date and fee to display in a table.

payments.php:
- Lines 36-70 receive registration using POST and validate the fields. Lines 74-95 check games.dat for the ID and fee.
- Lines 97-129 check payments.dat for the same player and game before appending a record.
- Lines 164-208 validate a payment update. Lines 210-244 read payments.dat, replace the matching payment in updatedData and rewrite the file with "w" mode.
- Lines 271-330 read both files to calculate fee minus amount paid, then show Paid, Partial or Unpaid.

summary.php:
- Lines 48-79 use nested while loops to read each game and find its players in payments.dat.
- Lines 81-92 calculate expected = players * fee, and outstanding = expected - collected, then display the table.

CSS:
- All pages link styles.css (index.html line 6). In styles.css, lines 2-50 set the background, green header, navigation and white sections. Lines 61-108 style links, forms and tables so the pages look consistent.