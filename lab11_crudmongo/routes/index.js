const express = require('express');
const router = express.Router();
const { connectUserModel } = require('../models/user');

router.get('/', async function (req, res, next) {
  try {
    const user = await connectUserModel('dbmogonodjs');
    const userFind = await user.find();
    res.render('index', { ds: userFind });
  } catch (err) {
    next(err);
  }
});

router.get('/form-add', function (req, res) {
  res.render('form-add', {});
});

router.post('/add', async function (req, res, next) {
  try {
    const user = await connectUserModel('dbmogonodjs');
    await user.create({
      name: req.body.name,
      age: Number(req.body.age),
    });
    res.redirect('/');
  } catch (err) {
    next(err);
  }
});

router.get('/form-update/:id', async function (req, res, next) {
  try {
    const user = await connectUserModel('dbmogonodjs');
    const userFind = await user.findById(req.params.id);
    if (!userFind) {
      return res.redirect('/');
    }
    res.render('form-update', { user: userFind });
  } catch (err) {
    next(err);
  }
});

router.post('/update', async function (req, res, next) {
  try {
    const user = await connectUserModel('dbmogonodjs');
    await user.findByIdAndUpdate(req.body.id, {
      name: req.body.name,
      age: Number(req.body.age),
    });
    res.redirect('/');
  } catch (err) {
    next(err);
  }
});

router.get('/form-delete/:id', async function (req, res, next) {
  try {
    const user = await connectUserModel('dbmogonodjs');
    await user.findByIdAndDelete(req.params.id);
    res.redirect('/');
  } catch (err) {
    next(err);
  }
});

module.exports = router;
