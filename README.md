# Wordoku
## The game of Sudoku, only with words
Wordoku is a variation on Sudoku where alphabetic letters are used instead of numbers.
Unlike other word sudoku games with just a few 9 letter words, Wordoku challenges you with
with a list of nearly 1,000 of the most commonly used 9-letter English words.

## Regenerating definitions

`getdefs.php` (offline helper that builds `9plus-def.json`) reads a WordsAPI/RapidAPI key from the `RAPIDAPI_KEY` environment variable: `RAPIDAPI_KEY=... php getdefs.php`. Never commit API keys.
