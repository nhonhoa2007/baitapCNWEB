const { mongoose, connectUserModel } = require('./models/user');

const updateUser = async () => {
  try {
    const user = await connectUserModel('quandb');
    await user.updateOne({ age: { $gte: 40 } }, { name: 'quannew' });
    const userFind = await user.findOne({ name: 'quannew' });
    console.log('Update user: ' + userFind);
  } catch (err) {
    console.error(err);
  } finally {
    await mongoose.disconnect();
  }
};

updateUser();
