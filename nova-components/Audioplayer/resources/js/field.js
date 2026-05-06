import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'

Nova.booting((app, store) => {
  app.component('index-audioplayer', IndexField)
  app.component('detail-audioplayer', DetailField)
  app.component('form-audioplayer', FormField)
})
