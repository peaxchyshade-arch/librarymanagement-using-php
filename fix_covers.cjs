const fs = require('fs');

let content = fs.readFileSync('src/lib/mockData.ts', 'utf8');

// Replace coverPlaceholder definition
content = content.replace(
  /const coverPlaceholder = \((.|\n)*?\]\[hue % 10\]\s*\n\s*\}\?w=400&h=600&fit=crop`;/m,
  "const coverPlaceholder = (isbn: string) => `https://covers.openlibrary.org/b/isbn/${isbn.replace(/-/g, '')}-L.jpg`;"
);

// We need to replace coverImage: coverPlaceholder('...', X) with coverImage: coverPlaceholder('ACTUAL_ISBN')
// By looking at the preceding lines, we can extract the ISBN.
const blocks = content.split('coverImage: coverPlaceholder(');
let newContent = blocks[0];

for (let i = 1; i < blocks.length; i++) {
  const previousBlock = blocks[i-1];
  const thisBlock = blocks[i];
  
  const isbnMatch = previousBlock.match(/isbn:\s*'([^']+)'/);
  const isbn = isbnMatch ? isbnMatch[1] : '9780132350884'; // fallback
  
  // Remove the old arguments up to the closing paren
  const restOfBlock = thisBlock.replace(/^[^)]+\)/, `'${isbn}')`);
  newContent += "coverImage: coverPlaceholder(" + restOfBlock;
}

fs.writeFileSync('src/lib/mockData.ts', newContent);
console.log('Done');
