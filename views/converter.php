<?php require("partials/head.php") ?>
<?php require("partials/navbar.php") ?>
<main>
  <?php if ($uri == "/converter?from=pdf"): ?>
    <h1 class="text-center mt-5">PDF Converter</h1>
    <p class="text-center">Convert your PDF files to various formats easily and quickly.</p>
    <div class="container mt-4">
      <form enctype="multipart/form-data" class="mb-4">
        <div class="mb-3">
          <label for="pdfFile" class="form-label">Select PDF file to convert:</label>
          <input class="form-control" type="file" id="pdfFile" name="pdfFile" accept="application/pdf" required>
        </div>
        <div class="mb-3">
          <label for="outputFormat" class="form-label">Choose output format:</label>
          <select class="form-select" id="outputFormat" name="outputFormat" required>
            <option value="docx">DOCX</option>
            <option value="txt">TXT</option>
            <option value="jpg">JPG</option>
            <option value="png">PNG</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Convert PDF</button>
      </form>
    </div>
  <?php endif ?>
</main>


<?php require("partials/footer.php") ?>
