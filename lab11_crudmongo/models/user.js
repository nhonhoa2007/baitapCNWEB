const mongoose = require('mongoose');

const userSchema = new mongoose.Schema({
  name: String,
  age: Number,
});

/**
 * Connect to the given MongoDB database and return the User model.
 */
async function connectUserModel(dbName) {
  if (mongoose.connection.readyState === 0) {
    await mongoose.connect(`mongodb://127.0.0.1:27017/${dbName}`);
  }
  return mongoose.models.user || mongoose.model('user', userSchema);
}

module.exports = { mongoose, connectUserModel };
