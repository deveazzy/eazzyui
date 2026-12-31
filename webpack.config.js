const path = require("path");

module.exports = (env = {}) => {
  const isProduction =
    env.production === true ||
    env.production === "true" ||
    process.env.NODE_ENV === "production";

  return {
    mode: isProduction ? "production" : "development",
    entry: {
      main: path.resolve(__dirname, "src/js/main.js"),
    },
    output: {
      filename: "[name].bundle.js",
      path: path.resolve(__dirname, "public/assets/dist"),
      clean: true,
    },
    module: {
      rules: [
        {
          test: /\.js$/,
          exclude: /node_modules/,
          use: {
            loader: "babel-loader",
          },
        },
      ],
    },
    devtool: isProduction ? "source-map" : "eval-source-map",
  };
};
