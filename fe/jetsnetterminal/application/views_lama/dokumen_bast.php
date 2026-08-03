<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BAST</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <style>
        .cke_notifications_area {
            display: none !important;
        }
        body {
            font-family: "Calibri", sans-serif;
        }
        .header-title {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .content {
            text-align: justify;
            font-size: 11pt;
        }
        .table-container {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
        }
        .table-container th, .table-container td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        .table-container th {
            background-color: #f2f2f2;
        }
        .total-row td {
            font-weight: bold;
        }
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .signature-section div {
            text-align: center;
            width: 45%;
        }
        .toolbox {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        #editor {
            height: 100%;
        }
        .editor-container {
            height: 80vh;
        }
        .text-center{
            position:fixed !important;
            bottom:0;
            margin:0 auto;
            width:100%;
            font-weight:bold;
        }
        .text-center .btn{
            width:100%;
            padding:7px;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
</head>
<body>
    <div class="editor-container">
        <textarea id="editor"><?php echo $content; ?></textarea>
    </div>

    <div class="text-center mt-3">
        <button class="btn btn-primary" id="sendToEmail">
            <i class="fas fa-envelope"></i> KIRIM EMAIL
        </button>
    </div>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            CKEDITOR.replace('editor', {
                extraPlugins: 'toolbar',
                toolbar: [
                    { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline'] },
                    { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock'] },
                    { name: 'styles', items: ['Format'] },
                    { name: 'insert', items: ['Table', 'Image'] }
                ],
                format_tags: 'p;h1;h2;h3;pre',
                height: '90vh',
                resize_enabled: true,
                readOnly: true,
                contentsCss: [
                    'body { font-family: "Calibri", sans-serif; }',
                    'h2 { font-size: 18pt; font-weight: bold; text-align: center; margin: 20px 0; }'
                ],
                removeButtons: '',
                removePlugins: 'elementspath',
                resize_enabled: true
            });

            $('#sendToEmail').click(function() {
        try {
            // Ambil konten dari CKEditor
            const htmlContent = CKEDITOR.instances.editor.getData();
            
            // Fungsi untuk membersihkan tag HTML dan memformat konten
            function cleanAndFormatContent(html) {
                // Buat element temporary
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = html;
                
                // Fungsi rekursif untuk memproses node
                function processNode(node) {
                    let result = '';
                    
                    // Proses setiap child node
                    node.childNodes.forEach(child => {
                        if (child.nodeType === 3) { // Text node
                            result += child.textContent;
                        } else if (child.nodeType === 1) { // Element node
                            let content = processNode(child);
                            
                            // Tambahkan formatting berdasarkan tag
                            switch(child.tagName.toLowerCase()) {
                                case 'h1':
                                case 'h2':
                                case 'h3':
                                    result += '\n\n' + content.toUpperCase() + '\n\n';
                                    break;
                                    
                                case 'p':
                                    result += '\n' + content + '\n';
                                    break;
                                    
                                case 'br':
                                    result += '\n';
                                    break;
                                    
                                case 'strong':
                                case 'b':
                                    result += content;
                                    break;
                                    
                                case 'table':
                                    result += '\n\n' + formatTable(child) + '\n\n';
                                    break;
                                    
                                default:
                                    result += content;
                            }
                        }
                    });
                    
                    return result;
                }
                
                // Fungsi khusus untuk memformat tabel
                function formatTable(tableNode) {
                    let result = '';
                    const rows = tableNode.rows;
                    
                    // Proses setiap baris
                    for (let i = 0; i < rows.length; i++) {
                        const cells = rows[i].cells;
                        const cellContents = [];
                        
                        // Proses setiap sel
                        for (let j = 0; j < cells.length; j++) {
                            cellContents.push(cells[j].textContent.trim());
                        }
                        
                        // Gabungkan sel dengan tab atau spasi
                        result += cellContents.join('\t\t');
                        result += '\n';
                        
                        // Tambahkan garis pemisah setelah header
                        if (i === 0) {
                            result += '-'.repeat(result.length) + '\n';
                        }
                    }
                    
                    return result;
                }
                
                // Proses konten
                let cleanContent = processNode(tempDiv);
                
                // Bersihkan multiple newlines
                cleanContent = cleanContent.replace(/\n\s*\n\s*\n/g, '\n\n');
                
                // Bersihkan whitespace di awal dan akhir
                cleanContent = cleanContent.trim();
                
                return cleanContent;
            }
            
            // Bersihkan dan format konten
            const cleanContent = cleanAndFormatContent(htmlContent);
            
            // Buat mailto link dengan konten yang sudah dibersihkan
            const mailtoLink = 'mailto:?subject=' + 
                encodeURIComponent('Berita Acara Serah Terima Uang Tunai') + 
                '&body=' + encodeURIComponent(cleanContent);
            
            // Buka email client
            window.location.href = mailtoLink;
            
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mencoba mengirim email. Silakan coba lagi.');
        }
    });
        });
    </script>
</body>
</html>
