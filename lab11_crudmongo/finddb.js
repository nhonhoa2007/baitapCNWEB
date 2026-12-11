const { mongoose, connectUserModel } = require('./models/user');

const findUser = async () => {
  try {
    const user = await connectUserModel('quandb');
    const userFind = await user.find();
    console.log('Find user: ' + userFind);
  } catch (err) {
    console.error(err);
  } finally {
    await mongoose.disconnect();
  }
};

findUser();
