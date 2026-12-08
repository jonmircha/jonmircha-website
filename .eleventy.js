module.exports = function (eleventyConfig) {
  const markdownIt = require("markdown-it");
  const markdownItAnchor = require("markdown-it-anchor");
  const syntaxHighlight = require("@11ty/eleventy-plugin-syntaxhighlight");
  const markdownLib = markdownIt({ html: true }).use(markdownItAnchor);

  eleventyConfig.setLibrary("md", markdownLib);

  eleventyConfig.addPlugin(syntaxHighlight);

  eleventyConfig.addPassthroughCopy("_code/assets");
  eleventyConfig.addPassthroughCopy("_code/img");
  eleventyConfig.addPassthroughCopy("_code/.htaccess");
  eleventyConfig.addPassthroughCopy("_code/checkout.php");
  eleventyConfig.addPassthroughCopy("_code/gracias.php");
  eleventyConfig.addPassthroughCopy("_code/mandar-paypal.php");
  eleventyConfig.addPassthroughCopy("_code/cv-jonmircha.pdf");

  eleventyConfig.addGlobalData("permalink", () => {
    return (data) =>
      `${data.page.filePathStem}.${data.page.outputFileExtension}`;
  });

  eleventyConfig.addFilter("spanishDate", function (value) {
    return new Date(`${value}T00:00:00`)
      .toDateString()
      .slice(4)
      .replace("Jan", "Ene")
      .replace("Apr", "Abr")
      .replace("Aug", "Ago")
      .replace("Dec", "Dic");
  });

  /* eleventyConfig.addCollection("posts", function (collectionApi) {
    return collectionApi.getFilteredByGlob("*.md");
  }); */

  return {
    dir: {
      input: "_code",
      output: "_site",
    },
  };
};
